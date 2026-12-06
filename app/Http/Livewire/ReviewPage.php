<?php

namespace App\Http\Livewire;

use App\Models\GoogleAccessToken;
use Exception;
use Livewire\Component;
use Google\Client;
use Google\Service\MyBusinessAccountManagement;
use Google\Service\MyBusinessBusinessInformation;
use GuzzleHttp\Client as HttpClient;
use App\Support\Collection;
use Livewire\WithPagination;

class ReviewPage extends Component
{
    use WithPagination;

    public $selectedDate = null;
    public $selectedBusinessId = null;
    public $selectedBusinessLocationId;
    public $businessLists;
    public $googleBusinesses;
    protected $collectedReviews;
    public $selectedStartDate;
    public $selectedEndDate;
    public $averageRating;
    public $totalRating;
    public $isLoading = false;
    public $alertMessage = null;
    public $alertType = 'error';

    public function getGoogleBusinesses()
    {
        return GoogleAccessToken::all();
    }

    public function mount()
    {
        $this->googleBusinesses = $this->getGoogleBusinesses();
        if (count($this->googleBusinesses) > 0) {
            $this->selectedBusinessId = $this->googleBusinesses->first()->id;
            $googleAccessToken = GoogleAccessToken::findOrFail($this->selectedBusinessId);
            $client = new Client();
            $client->setAccessToken($googleAccessToken->access_token);
            $client->addScope("https://www.googleapis.com/auth/business.manage");

            try {
                $service = new MyBusinessAccountManagement($client);
                $accounts = $service->accounts->listAccounts();
            } catch (\Exception $e) {
                $newAccessToken = $this->refreshAccessToken($googleAccessToken->refresh_token);
                // Update the access token in your database
                if ($newAccessToken) {
                    $googleAccessToken->update(['access_token' => $newAccessToken]);
                    $client->setAccessToken($googleAccessToken->access_token);
                } else {
                    return;
                }
            }

            try {
                $service = new MyBusinessAccountManagement($client);
                $accounts = $service->accounts->listAccounts();
                $account = $accounts[0];

                $this->businessLists = $this->getBusinessLists($account, $client);
                if (count($this->businessLists) > 0) {
                    $this->selectedBusinessLocationId = $this->businessLists[0]['name'];
                }
            } catch (\Exception $e) {
                $this->alertMessage = "An error occurred: " . $e->getMessage() . ". Please go to <a href='/connection' style='color:blue'>Connection</a> page to delete and re-connect, and make sure you tick the access to See and Edit Google Business Listings";
            }

            // Set default start date to last week
            $this->selectedStartDate = now()->subWeek()->format('Y-m-d');

            // Set default end date to today
            $this->selectedEndDate = now()->format('Y-m-d');
        }
    }

    public function updatingReviewsPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $this->isLoading = false;
        $this->googleBusinesses = $this->getGoogleBusinesses();
        if (count($this->googleBusinesses) > 0) {
            // $this->selectedBusinessId = $this->googleBusinesses->first()->id;
            $googleAccessToken = GoogleAccessToken::findOrFail($this->selectedBusinessId);
            $client = new Client();
            $client->setAccessToken($googleAccessToken->access_token);
            $client->addScope("https://www.googleapis.com/auth/business.manage");

            try {
                $service = new MyBusinessAccountManagement($client);
                $accounts = $service->accounts->listAccounts();
            } catch (\Exception $e) {
                $newAccessToken = $this->refreshAccessToken($googleAccessToken->refresh_token);
                // Update the access token in your database
                if ($newAccessToken) {
                    $googleAccessToken->update(['access_token' => $newAccessToken]);
                    $client->setAccessToken($googleAccessToken->access_token);
                } else {
                    return view('livewire.review-page', [
                        'reviews' => [],
                    ]);
                }
            }

            try {
                $service = new MyBusinessAccountManagement($client);
                $accounts = $service->accounts->listAccounts();
                $account = $accounts[0];

                $this->collectedReviews = $this->getBusinessReviews($googleAccessToken->access_token, $account, $this->selectedBusinessLocationId);
            } catch (\Exception $e) {
                $this->alertMessage = "An error occurred: " . $e->getMessage() . ". Please go to <a href='/connection' style='color:blue'>Connection</a> page to delete and re-connect, and make sure you tick the access to See and Edit Google Business Listings";
            }
        }
        $this->isLoading = true;
        return view('livewire.review-page', [
            'reviews' => (new Collection($this->collectedReviews))->paginate(10),
        ]);
    }

    public function updatedSelectedBusinessId()
    {
        $this->businessLists = [];
        $this->selectedBusinessLocationId = null;
        $this->resetPage();

        $googleAccessToken = GoogleAccessToken::findOrFail($this->selectedBusinessId);

        if ($googleAccessToken) {
            $client = new Client();
            $client->setAccessToken($googleAccessToken->access_token);
            $client->addScope("https://www.googleapis.com/auth/business.manage");

            try {
                $service = new MyBusinessAccountManagement($client);
                $accounts = $service->accounts->listAccounts();
            } catch (\Exception $e) {
                $newAccessToken = $this->refreshAccessToken($googleAccessToken->refresh_token);
                // Update the access token in your database
                if ($newAccessToken) {
                    $googleAccessToken->update(['access_token' => $newAccessToken]);
                    $client->setAccessToken($googleAccessToken->access_token);
                } else {
                    return;
                }
            }

            try {
                $service = new MyBusinessAccountManagement($client);
                $accounts = $service->accounts->listAccounts();
                $account = $accounts[0];

                $this->businessLists = $this->getBusinessLists($account, $client);
            } catch (\Exception $e) {
                $this->alertMessage = "An error occurred: " . $e->getMessage() . ". Please go to <a href='/connection' style='color:blue'>Connection</a> page to delete and re-connect, and make sure you tick the access to See and Edit Google Business Listings";
            }
        }
    }

    public function updatedSelectedBusinessLocationId()
    {
        $this->collectedReviews = null;
        $this->resetPage();

        if ($this->selectedBusinessLocationId) {
            $googleAccessToken = GoogleAccessToken::findOrFail($this->selectedBusinessId);
            $client = new Client();
            $client->setAccessToken($googleAccessToken->access_token);
            $client->addScope("https://www.googleapis.com/auth/business.manage");

            try {
                $service = new MyBusinessAccountManagement($client);
                $accounts = $service->accounts->listAccounts();
            } catch (\Exception $e) {
                $newAccessToken = $this->refreshAccessToken($googleAccessToken->refresh_token);
                // Update the access token in your database
                if ($newAccessToken) {
                    $googleAccessToken->update(['access_token' => $newAccessToken]);
                    $client->setAccessToken($googleAccessToken->access_token);
                }
            }

            try {
                $service = new MyBusinessAccountManagement($client);
                $accounts = $service->accounts->listAccounts();
                $account = $accounts[0];

                $this->collectedReviews = $this->getBusinessReviews($googleAccessToken->access_token, $account, $this->selectedBusinessLocationId);
            } catch (\Exception $e) {
                $this->alertMessage = "An error occurred: " . $e->getMessage() . ". Please go to <a href='/connection' style='color:blue'>Connection</a> page to delete and re-connect, and make sure you tick the access to See and Edit Google Business Listings";
            }
        }
    }

    private function getBusinessLists($account, $client)
    {
        try {
            $service = new MyBusinessBusinessInformation($client);

            $locations = $service->accounts_locations;
            $queryParams = [
                "pageSize" => 100,
                'readMask' => "title,name,websiteUri"
            ];
            $locationsList = $locations->listAccountsLocations($account->name, $queryParams);
            $locationsArray = [];

            foreach ($locationsList->getLocations() as $location) {
                $locationsArray[] = [
                    'name' => $location->name,
                    'title' => $location->title,
                    'websiteUri' => $location->websiteUri,
                ];
            }

            return $locationsArray;
        } catch (Exception $e) {
            // Display a toast message or log the error
            if ($e->getCode() === 401) {
                $this->alertMessage = "Authentication failed. It appears that your connection has expired. To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
            } else {
                $this->alertMessage = "An error occurred: " . $e->getMessage() . ". Please go to <a href='/connection' style='color:blue'>Connection</a> page to re-login or delete and re-connect";
            }
            $this->alertType = 'error';

            // You might want to return a default value or handle the error in another way
            return [];
        }
    }

    private function getBusinessReviews($accessToken, $account, $location)
    {
        $url = "https://mybusiness.googleapis.com/v4/{$account->name}/{$location}/reviews";

        $httpClient = new HttpClient();

        try {
            $response = $httpClient->get($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Accept' => 'application/json',
                ],
            ]);

            $reviews = json_decode($response->getBody(), true);
            if (isset($reviews['averageRating'])) {
                $this->averageRating = $reviews['averageRating'];
            }
            if (isset($reviews['totalReviewCount'])) {
                $this->totalRating = $reviews['totalReviewCount'];
            }
            // dd($reviews);

            if ($this->selectedStartDate == null && $this->selectedEndDate == null) {
                return $reviews['reviews'];
            } else {
                $selectedStartDate = $this->selectedStartDate ?? '1970-01-01';
                $selectedEndDate = $this->selectedEndDate ?? '2099-01-01';

                $filteredReviews = [];
                foreach ($reviews['reviews'] as $review) {
                    $reviewDate = $review['createTime']; // Review's timestamp in the format "2023-05-29T05:12:44.820712Z"
                    if ($this->isDateInRange($reviewDate, $selectedStartDate, $selectedEndDate)) {
                        $filteredReviews[] = $review;
                    }
                }

                return $filteredReviews;
            }
        } catch (\Exception $e) {
            // Display a toast message or log the error
            if ($e->getCode() === 401) {
                $this->alertMessage = "Authentication failed. It appears that your connection has expired. To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
            } else {
                $this->alertMessage = "An error occurred: " . $e->getMessage() . ". Please go to <a href='/connection' style='color:blue'>Connection</a> page to re-login or delete and re-connect";
            }
            $this->alertType = 'error';
            return null;
        }
    }

    private function isDateInRange($date, $startDate, $endDate)
    {
        return ($date >= $startDate && $date <= $endDate);
    }

    private function refreshAccessToken($refreshToken)
    {
        try {
            $client = new HttpClient();

            $response = $client->post('https://oauth2.googleapis.com/token', [
                'form_params' => [
                    'client_id' => config('services.google.client_id'),
                    'client_secret' => config('services.google.client_secret'),
                    'refresh_token' => $refreshToken,
                    'grant_type' => 'refresh_token',
                ],
            ]);

            $data = json_decode($response->getBody(), true);

            return $data['access_token'];
        } catch (\Exception $e) {
            // Display a toast message or log the error
            if ($e->getCode() === 401) {
                $this->alertMessage = "Authentication failed. It appears that your connection has expired. To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
            } else {
                $this->alertMessage = "An error occurred: " . $e->getMessage() . ". Please go to <a href='/connection' style='color:blue'>Connection</a> page to re-login or delete and re-connect";
            }
            $this->alertType = 'error';
            return null;
        }
    }
}
