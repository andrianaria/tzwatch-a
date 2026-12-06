<?php

namespace App\Http\Livewire;

use App\Models\FacebookConnection;
use Livewire\Component;
use GuzzleHttp\Client as HttpClient;
use Livewire\WithPagination;
use Google\Cloud\Translate\V2\TranslateClient;
use Carbon\Carbon;

class InstagramMedia extends Component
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
                        'fields' => 'id, name, access_token, instagram_business_account',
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
        return view('livewire.instagram-media', [
            'posts' => $posts,
        ]);
    }

    public function getPosts($business, $endpoint)
    {
        if (isset($business['instagram_business_account'])) {
            $instagram_id = $business['instagram_business_account']['id'];
            $translate = new TranslateClient([
                'key' => config('services.google.api_key'),
            ]);

            $client = new HttpClient();
            $url = "https://graph.facebook.com/" . $instagram_id . "/media";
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
                    'fields' => 'id,ig_id,media_product_type,media_type,media_url,thumbnail_url,timestamp, caption,
                    username,like_count,comments_count',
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
            // dd($data);
            if (isset($data['data']) && is_array($data['data'])) {
                $posts = $data['data'];

                foreach ($posts as &$post) {
                    if (isset($post['caption'])) {
                        // Translate each review text and add it to the review array
                        $translation = $translate->translate($post['caption'], [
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
        } else {
            return [];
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

    public function viewComments($postId)
    {
        $route = route('instagram.comments', ['businessId' => $this->selectedBusinessId, 'locationId' => $this->selectedBusinessLocationId, 'postId' => $postId]);

        // Emit a browser event with the route
        $this->dispatchBrowserEvent('redirectToComments', ['url' => $route]);
    }
}
