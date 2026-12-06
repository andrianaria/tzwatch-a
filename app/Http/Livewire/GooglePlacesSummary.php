<?php

namespace App\Http\Livewire;

use App\Models\GoogleAccessToken;
use Exception;
use Livewire\Component;
use Google\Client;
use Google\Service\MyBusinessAccountManagement;
use Google\Service\MyBusinessBusinessInformation;
use GuzzleHttp\Client as HttpClient;

class GooglePlacesSummary extends Component
{
    public $selectedBusinessId = null;
    public $businessLists;
    public $googleBusinesses;
    public $summary;
    public $isLoading = false;
    public $errorMessage = null;

    public function getGoogleBusinesses()
    {
        return GoogleAccessToken::all();
    }

    public function mount()
    {
        $this->googleBusinesses = $this->getGoogleBusinesses();
    }

    public function render()
    {
        return view('livewire.google-places-summary', [
            'summary' => [],
        ]);
    }

    public function updatedSelectedBusinessId()
    {
        if ($this->selectedBusinessId) {
            $this->businessLists = [];
            // $this->resetPage();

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
                    if ($newAccessToken) {
                        // Update the access token in your database
                        $googleAccessToken->update(['access_token' => $newAccessToken]);
                        $client->setAccessToken($googleAccessToken->access_token);
                    }
                }
                try {
                    $service = new MyBusinessAccountManagement($client);
                    $accounts = $service->accounts->listAccounts();
                    $account = $accounts[0];

                    $this->businessLists = $this->getBusinessLists($googleAccessToken, $account, $client);
                } catch (\Exception $e) {
                    if ($e->getCode() === 401) {
                        $this->errorMessage = "Authentication failed. It appears that your connection has expired. To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
                    } else {
                        $this->errorMessage = "An error occurred: " . $e->getMessage();
                    }
                }
            }
        }
    }

    private function getBusinessLists($googleAccessToken, $account, $client)
    {
        try {
            $service = new MyBusinessBusinessInformation($client);

            $locations = $service->accounts_locations;

            $queryParams = [
                "pageSize" => 100,
                'readMask' => "title,name,websiteUri,metadata,profile"
            ];
            $locationsList = $locations->listAccountsLocations($account->name, $queryParams);
            $locationsArray = [];

            foreach ($locationsList->getLocations() as $location) {
                $locationsArray[] = [
                    'name' => $location->name,
                    'title' => $location->title,
                    'websiteUri' => $location->websiteUri,
                    'rating' => $this->getBusinessRating($googleAccessToken, $account, $location->name),
                ];
            }

            return $locationsArray;
        } catch (Exception $e) {
            if ($e->getCode() === 401) {
                $this->errorMessage = "Authentication failed. It appears that your connection has expired. To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
            } else {
                $this->errorMessage = "An error occurred: " . $e->getMessage();
            }

            // You might want to return a default value or handle the error in another way
            return [];
        }
    }

    private function getBusinessRating($accessToken, $account, $location)
    {
        $url = "https://mybusiness.googleapis.com/v4/{$account->name}/{$location}/reviews";
        $httpClient = new HttpClient();

        try {
            $response = $httpClient->get($url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $accessToken->access_token,
                    'Accept' => 'application/json',
                ],
            ]);

            $rating = json_decode($response->getBody(), true);

            if (isset($rating['averageRating'])) {

                // Use the overall rating as needed
                return $rating['averageRating'];
            } else {
                return 0;
            }
        } catch (\Exception $e) {
            if ($e->getCode() === 401) {
                $this->errorMessage = "Authentication failed. It appears that your connection has expired. To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
            } else {
                $this->errorMessage = "An error occurred: " . $e->getMessage();
            }
            // Handle error
            return null;
        }
    }

    private function refreshAccessToken($refreshToken)
    {
        $client = new HttpClient();
        try {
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
            if ($e->getCode() === 401) {
                $this->errorMessage = "Authentication failed. It appears that your connection has expired. To resolve this issue, please click <a href='/connection' style='color:blue'>here</a> to access your Connections and log in again to your account.";
            } else {
                $this->errorMessage = "An error occurred: " . $e->getMessage();
            }
            return null;
        }
    }
}
