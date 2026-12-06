<?php

namespace App\Http\Livewire;

use App\Models\FacebookConnection;
use Livewire\Component;
use GuzzleHttp\Client as HttpClient;
use Livewire\WithPagination;
use Google\Cloud\Translate\V2\TranslateClient;
use Carbon\Carbon;

class FacebookPosts extends Component
{
    use WithPagination;

    public $selectedDate = null;
    public $selectedBusinessId = null;
    public $selectedBusinessLocationId;
    public $facebookPages;
    public $businessLists;
    protected $collectedPosts;
    public $postsPaging;
    public $selectedStartDate;
    public $selectedEndDate;
    public $isLoading = false;
    public $endpoint;
    public $errorMessage = null;

    public function getFacebookConnections()
    {
        return FacebookConnection::all();
    }

    public function mount()
    {
        $this->facebookPages = $this->getFacebookConnections();
        $this->isLoading = false;

        if (count($this->facebookPages) > 0) {
            $this->selectedBusinessId = $this->facebookPages->first()->id;
            $accessToken = FacebookConnection::findOrFail($this->selectedBusinessId);

            $client = new HttpClient();
            try {
                $response = $client->get("https://graph.facebook.com/me/accounts", [
                    'query' => [
                        'access_token' => $accessToken->token,
                    ],
                ]);

                // Parse the JSON response
                $data = json_decode($response->getBody(), true);
                // Extract the list of Pages
                $this->businessLists = $data['data'];
                $this->selectedBusinessLocationId = $this->businessLists[0]['id'];
            } catch (\Exception $e) {
                $this->errorMessage = "An error occurred: " . $e->getMessage() . ". To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
            }
        }

        // Set default start date to last week
        $this->selectedStartDate = now()->subWeek()->format('Y-m-d');

        // Set default end date to today
        $this->selectedEndDate = now()->format('Y-m-d');
    }

    public function updatingReviewsPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $posts = [];
        $this->isLoading = true;
        $idToFind = $this->selectedBusinessLocationId;
        if ($this->businessLists) {
            $filteredBusinesses = array_filter($this->businessLists, function ($item) use ($idToFind) {
                return $item['id'] == $idToFind;
            });
            if (!empty($filteredBusinesses)) {
                $business = reset($filteredBusinesses);
                $this->collectedPosts = $this->getPosts($business, $this->endpoint);
            }
            $this->isLoading = false;

            $posts = $this->collectedPosts;
        }
        return view('livewire.facebook-posts', [
            'posts' => $posts,
        ]);
    }

    public function getPosts($business, $endpoint)
    {
        $translate = new TranslateClient([
            'key' => config('services.google.api_key'),
        ]);

        $client = new HttpClient();
        $url = "https://graph.facebook.com/" . $business['id'] . "/feed";
        try {
            if ($endpoint) {
                $url = $endpoint;
                $response = $client->get($url, []);
            } else {
                // check date
                $startDate = null;
                $endDate = null;

                if (!empty($this->selectedStartDate)) {
                    $startDate = date('d M Y', strtotime($this->selectedStartDate));
                }

                if (!empty($this->selectedEndDate)) {
                    $endDate = date('d M Y', strtotime($this->selectedEndDate));
                }

                $query = [
                    'fields' => 'likes.limit(0).summary(true),comments.limit(0).summary(true),message,created_time',
                    'access_token' => $business['access_token'],
                ];

                if (!empty($startDate)) {
                    $query['since'] = $startDate;
                }

                if (!empty($endDate)) {
                    $query['until'] = $endDate;
                    if (!empty($startDate)) {
                        if (Carbon::parse($this->selectedEndDate)->lt(Carbon::parse($this->selectedStartDate))) {
                            $this->dispatchBrowserEvent(
                                'showToast',
                                ['type' => 'error',  'message' => "End date can not be earlier that start date"]
                            );
                            $this->selectedEndDate = null;
                            return [];
                        }
                    }
                }
                $response = $client->get($url, [
                    'query' => $query,
                ]);
            }

            $data = json_decode($response->getBody(), true);
            if (isset($data['data']) && is_array($data['data'])) {
                $posts = $data['data'];

                foreach ($posts as &$post) {
                    if (isset($post['message'])) {
                        // Translate each review text and add it to the review array
                        $translation = $translate->translate($post['message'], [
                            'target' => 'en', // Translate to English
                        ]);

                        // Update the 'translated_text' key in the review array with the translation
                        $post['translated_text'] = $translation['text'];
                    }
                }

                if (isset($data['paging'])) {
                    $this->postsPaging = $data['paging'];
                }
                $this->endpoint = null;
                return $posts;
            } else {
                return [];
            }
        } catch (\Exception $e) {
            $this->errorMessage = "An error occurred: " . $e->getMessage() . ". To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
        }
    }

    public function fetchOtherPostPage($endpoint)
    {
        $this->endpoint = $endpoint;
    }

    public function updatePosts()
    {
        $idToFind = $this->selectedBusinessLocationId;
        $this->isLoading = true;

        $filteredBusinesses = array_filter($this->businessLists, function ($item) use ($idToFind) {
            return $item['id'] == $idToFind;
        });
        if (!empty($filteredBusinesses)) {
            $business = reset($filteredBusinesses);
            $this->collectedPosts = $this->getPosts($business, null);
            // dd($this->collectedPosts);
        }
        $this->isLoading = false;
    }

    public function updatedSelectedBusinessLocationId()
    {
        $this->updatePosts();
    }

    public function  viewComments($postId)
    {
        // Construct the URL with both parameters as query parameters
        $route = route('facebook.comments', ['businessId' => $this->selectedBusinessId, 'locationId' => $this->selectedBusinessLocationId, 'postId' => $postId]);

        // Redirect to the comments page
        return redirect()->to($route);
    }
}
