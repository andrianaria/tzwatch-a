<?php

namespace App\Http\Livewire;

use App\Models\FacebookConnection;
use Livewire\Component;
use Livewire\WithPagination;
use Google\Cloud\Translate\V2\TranslateClient;

class InstagramComments extends Component
{
    use WithPagination;

    public $post_id;
    public $business_id;
    public $location_id;
    public $comments;
    public $post;
    protected $translate;
    public $isLoading = false;
    public $selectedBusiness;
    public $commentsPaging;
    public $endpoint;
    public $errorMessage = null;

    public function mount($business_id, $location_id, $post_id)
    {
        $this->post_id = $post_id;
        $this->business_id = $business_id;
        $this->location_id = $location_id;
        $this->getBusinessList();
    }

    public function getBusinessList()
    {
        $accessToken = FacebookConnection::findOrFail($this->business_id);

        $client = new \GuzzleHttp\Client();
        try {
            $response = $client->get("https://graph.facebook.com/me/accounts", [
                'query' => [
                    'access_token' => $accessToken->token,
                ],
            ]);

            // Parse the JSON response
            $data = json_decode($response->getBody(), true);
            // Extract the list of Pages
            $businessLists = $data['data'];

            $idToFind = $this->location_id;

            $filteredBusinesses = array_filter($businessLists, function ($item) use ($idToFind) {
                return $item['id'] == $idToFind;
            });

            if (!empty($filteredBusinesses)) {
                $this->selectedBusiness = reset($filteredBusinesses);
            }
        } catch (\Exception $e) {
            $this->errorMessage = "An error occurred: " . $e->getMessage() . ". To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
        }
    }

    public function fetchPost()
    {
        $client = new \GuzzleHttp\Client();
        // Define the API endpoint URL
        $apiUrl = "https://graph.facebook.com/{$this->post_id}";

        // Add any additional query parameters as needed
        $queryParams = [
            'fields' => 'id,caption,media_type,media_url,thumbnail_url,timestamp', // Include the fields you want to retrieve
            'access_token' => $this->selectedBusiness['access_token'], // Include your access token
        ];

        try {
            // Make the GET request to retrieve the post
            $response = $client->get($apiUrl, [
                'query' => $queryParams,
            ]);

            $post = json_decode($response->getBody(), true);
            $post['translated_text'] = $this->translate->translate($post['caption'], [
                'target' => 'en', // Translate to English
            ]);

            // Parse the API response
            return $post;
        } catch (\Exception $e) {
            $this->errorMessage = "An error occurred: " . $e->getMessage() . ". To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
        }
    }

    public function fetchOtherCommentPage($endpoint)
    {
        $this->endpoint = $endpoint;
    }

    public function fetchComments($endpoint)
    {
        $this->isLoading = true;
        // Fetch comments using the Facebook API based on $this->post_id
        // You'll need to implement the logic to call the API here

        $client = new \GuzzleHttp\Client();
        try {
            if ($endpoint) {
                $response = $client->get($endpoint, []);
            } else {
                $response = $client->get("https://graph.facebook.com/{$this->post_id}/comments", [
                    'query' => [
                        'field' => 'id,timestamp,text,from,likes',
                        'access_token' => $this->selectedBusiness['access_token'],
                    ],
                ]);
            }

            $data = json_decode($response->getBody(), true);

            if (isset($data['data']) && is_array($data['data'])) {
                $comments = $data['data'];

                foreach ($comments as &$comment) {
                    if (isset($comment['text'])) {
                        // Translate each review text and add it to the review array
                        $translation = $this->translate->translate($comment['text'], [
                            'target' => 'en', // Translate to English
                        ]);

                        // Update the 'translated_text' key in the review array with the translation
                        $comment['translated_text'] = $translation['text'];
                    }
                    if (isset($comment['id'])) {
                        $response2 = $client->get("https://graph.facebook.com/{$comment['id']}", [
                            'query' => [
                                'field' => 'id,username,text,like_count, from',
                                'access_token' => $this->selectedBusiness['access_token'],
                            ],
                        ]);
                        $data = json_decode($response2->getBody(), true);
                        // dd($data);
                    }
                }

                if (isset($data['paging'])) {
                    $this->commentsPaging = $data['paging'];
                }
                $this->isLoading = false;
                $this->endpoint = null;

                return $comments;
            } else {
                return [];
            }
        } catch (\Exception $e) {
            $this->errorMessage = "An error occurred: " . $e->getMessage() . ". To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
        }
    }

    public function render()
    {
        $this->translate = new TranslateClient([
            'key' => config('services.google.api_key'),
        ]);
        $this->post = $this->fetchPost();
        $this->comments = $this->fetchComments($this->endpoint);
        // dd($this->comments);
        return view('livewire.instagram-comments', [
            'comments' => $this->comments,
        ]);
    }
}
