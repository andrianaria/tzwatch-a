<?php

namespace App\Http\Livewire;

use App\Models\FacebookConnection;
use Livewire\Component;
use GuzzleHttp\Client as HttpClient;
use App\Support\Collection;
use Livewire\WithPagination;
use Google\Cloud\Translate\V2\TranslateClient;

class FacebookPage extends Component
{
    use WithPagination;

    public $selectedDate = null;
    public $selectedBusinessId = null;
    public $selectedBusinessLocationId;
    public $facebookPages;
    public $businessLists;
    protected $collectedReviews;
    public $selectedStartDate;
    public $selectedEndDate;
    public $overallRating;
    public $isLoading = false;
    public $errorMessage = null;

    public function getFacebookConnections()
    {
        return FacebookConnection::all();
    }

    public function mount()
    {
        $this->facebookPages = $this->getFacebookConnections();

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
            } catch (\Exception $e) {
                if ($e->getCode() === 401) {
                    $this->errorMessage = "Authentication failed. It appears that your connection has expired. To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
                } else {
                    $this->errorMessage = "An error occurred: " . $e->getMessage();
                }
            }

            // Parse the JSON response
            $data = json_decode($response->getBody(), true);
            // Extract the list of Pages
            $this->businessLists = $data['data'];
            $this->selectedBusinessLocationId = $this->businessLists[0]['id'];
            // $this->overallRating = $this->getOverallRating($this->selectedBusinessLocationId);
            // $this->collectedReviews = $this->getReviews($this->selectedBusinessLocationId);
        }
    }

    public function updatingReviewsPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $reviews = [];
        $this->isLoading = false;
        $idToFind = $this->selectedBusinessLocationId;
        if ($this->businessLists) {
            $filteredBusinesses = array_filter($this->businessLists, function ($item) use ($idToFind) {
                return $item['id'] == $idToFind;
            });
            if (!empty($filteredBusinesses)) {
                $business = reset($filteredBusinesses);
                $this->overallRating = $this->getOverallRating($business);
                $this->collectedReviews = $this->getReviews($business);
            }

            $reviews = (new Collection($this->collectedReviews))->paginate(5);
            $this->isLoading = true;
        }
        return view('livewire.facebook-page', [
            'reviews' => $reviews,
        ]);
    }

    public function getOverallRating($business)
    {
        $client = new HttpClient();
        try {
            $response = $client->get("https://graph.facebook.com/" . $business['id'], [
                'query' => [
                    'fields' => 'overall_star_rating,rating_count',
                    'access_token' => $business['access_token'],
                ],
            ]);
        } catch (\Exception $e) {
            if ($e->getCode() === 401) {
                $this->errorMessage = "Authentication failed. It appears that your connection has expired. To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
            } else {
                $this->errorMessage = "An error occurred: " . $e->getMessage();
            }
        }

        $data = json_decode($response->getBody(), true);
        return $data;
    }

    public function getReviews($business)
    {

        $translate = new TranslateClient([
            'key' => config('services.google.api_key'),
        ]);

        // https://graph.facebook.com/{page-id}
        //  ?fields=ratings{open_graph_story,recommendation_type,has_review}
        //  &access_token={page-access-token}
        $client = new HttpClient();
        try {
            $response = $client->get("https://graph.facebook.com/" . $business['id'], [
                'query' => [
                    'fields' => 'ratings',
                    'access_token' => $business['access_token'],
                ],
            ]);
        } catch (\Exception $e) {
            if ($e->getCode() === 401) {
                $this->errorMessage = "Authentication failed. It appears that your connection has expired. To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
            } else {
                $this->errorMessage = "An error occurred: " . $e->getMessage();
            }
        }

        $data = json_decode($response->getBody(), true);

        if (isset($data['ratings']) && is_array($data['ratings']) && isset($data['ratings']['data'])) {
            $reviews = $data['ratings']['data'];

            foreach ($reviews as &$review) {
                if (isset($review['review_text'])) {
                    // Translate each review text and add it to the review array
                    $translation = $translate->translate($review['review_text'], [
                        'target' => 'en', // Translate to English
                    ]);

                    // Update the 'translated_text' key in the review array with the translation
                    $review['translated_text'] = $translation['text'];
                }
            }
            return $reviews;
        } else {
            return [];
        }
    }

    public function updatedSelectedBusinessLocationId()
    {
        $idToFind = $this->selectedBusinessLocationId;
        $filteredBusinesses = array_filter($this->businessLists, function ($item) use ($idToFind) {
            return $item['id'] == $idToFind;
        });
        if (!empty($filteredBusinesses)) {
            $business = reset($filteredBusinesses);
            $this->overallRating = $this->getOverallRating($business);
            $this->collectedReviews = $this->getReviews($business);
        }
    }

    // private function isDateInRange($date, $startDate, $endDate)
    // {
    //     return ($date >= $startDate && $date <= $endDate);
    // }

    // private function refreshAccessToken($refreshToken)
    // {
    //     $client = new HttpClient();

    //     $response = $client->post('https://oauth2.googleapis.com/token', [
    //         'form_params' => [
    //             'client_id' => config('services.google.client_id'),
    //             'client_secret' => config('services.google.client_secret'),
    //             'refresh_token' => $refreshToken,
    //             'grant_type' => 'refresh_token',
    //         ],
    //     ]);

    //     $data = json_decode($response->getBody(), true);

    //     return $data['access_token'];
    // }
}
