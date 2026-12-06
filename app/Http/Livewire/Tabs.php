<?php

// app/Http/Livewire/Tabs.php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\ConnectedInstagramAccount;
use App\Models\FacebookConnection;
use App\Models\GoogleAccessToken;

class Tabs extends Component
{
    public $activeTab = 'google';
    public $googlePlaceId = ''; // Input field value
    public $connectedGoogleBusinessAccounts = []; // Array to store connected Google Place IDs
    public $connectedInstagramAccounts = [];
    public $connectedFacebookAccounts = [];
    protected $listeners = ['updatedData' => '$refresh'];

    public function switchTab($tab)
    {
        $this->activeTab = $tab;

        // Fetch connected Instagram accounts when the "Instagram" tab is active
        if ($tab === 'instagram') {
            $this->connectedInstagramAccounts = ConnectedInstagramAccount::pluck('username')->toArray();
        } else if ($tab == 'google') {
            $this->connectedGoogleBusinessAccounts = GoogleAccessToken::all();
        } else if ($tab == 'facebook') {
            $this->connectedFacebookAccounts = FacebookConnection::all();
        }
    }

    public function render()
    {
        if ($this->activeTab == 'google') {
            $this->connectedGoogleBusinessAccounts = GoogleAccessToken::all();
        } else if ($this->activeTab == 'facebook') {
            $this->connectedFacebookAccounts = FacebookConnection::all();
        }

        return view('livewire.tabs', [
            'activeTab' => $this->activeTab,
        ]);
    }

    // Method to handle connecting to Instagram
    public function connectInstagram()
    {
        // Redirect the user to the Instagram authorization page
        return redirect()->route('instagram.connect');
    }

    public function deleteGooglePlace($googlePlaceId)
    {
        // Find the Google Place by ID
        $place = GoogleAccessToken::findOrFail($googlePlaceId);

        // Perform the deletion
        $place->delete();

        $this->dispatchBrowserEvent(
            'showToast',
            ['type' => 'success',  'message' => 'Google Business Account is deleted successfully!']
        );
    }

    public function deleteFacebookAccount($facebookId)
    {
        // Find the Account by ID
        $account = FacebookConnection::findOrFail($facebookId);

        // Perform the deletion
        $account->delete();

        $this->dispatchBrowserEvent(
            'showToast',
            ['type' => 'success',  'message' => 'Facebook Business Account is logged out successfully!']
        );
    }

    public function initiateGoogleOAuth()
    {
        return redirect()->route('google.oauth');
    }

    public function initiateFacebookOAuth()
    {
        return redirect()->route('facebook.oauth');
    }

    public function initiateInstagramOAuth()
    {
        return redirect()->route('instagram.oauth');
    }
}
