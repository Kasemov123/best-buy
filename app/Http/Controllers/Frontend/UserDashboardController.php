<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Order;
use App\Models\Profile;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserDashboardController extends Controller
{
    /**
     * Display the user dashboard.
     */
    public function index()
    {
        $user = auth()->user()->load('profile');
        $recentOrders = Order::where('user_id', auth()->id())
            ->latest()
            ->take(5)
            ->get();
            
        return view('frontend.user.dashboard', compact('user', 'recentOrders'));
    }
    
    /**
     * Display the user orders.
     */
    public function orders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
            
        return view('frontend.user.orders', compact('orders'));
    }
    
    /**
     * Display a specific order.
     */
    public function orderShow($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->with(['items.product.images', 'paymentMethod', 'shippingMethod'])
            ->firstOrFail();
            
        return view('frontend.user.order-detail', compact('order'));
    }
    
    /**
     * Display the user reviews.
     */
    public function reviews()
    {
        $reviews = auth()->user()->reviews()
            ->with('product.images')
            ->latest()
            ->paginate(10);
            
        return view('frontend.user.reviews', compact('reviews'));
    }
    
    /**
     * Display the profile edit form.
     */
    public function profileEdit()
    {
        $user = auth()->user()->load('profile');
        $countries = Country::all();
        $states = [];
        
        if ($user->profile && $user->profile->country_id) {
            $states = State::where('country_id', $user->profile->country_id)->get();
        }
        
        return view('frontend.user.profile-edit', compact('user', 'countries', 'states'));
    }
    
    /**
     * Update the user profile.
     */
    public function profileUpdate(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'current_password' => 'nullable|required_with:password|string',
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|numeric|digits_between:10,15',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country_id' => 'nullable|exists:countries,id',
            'state_id' => 'nullable|exists:states,id',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        // Update user
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        
        // Update password if provided
        if ($request->filled('password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'The current password is incorrect.']);
            }
            
            $user->update(['password' => Hash::make($request->password)]);
        }
        
        // Update or create profile
        $profileData = $request->only([
            'phone',
            'address',
            'city',
            'postal_code',
            'country_id',
            'state_id',
        ]);
        
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar');
            $avatarName = time() . '.' . $avatar->getClientOriginalExtension();
            $avatar->move(public_path('images/avatars'), $avatarName);
            $profileData['avatar'] = 'images/avatars/' . $avatarName;
            
            // Delete old avatar if exists
            if ($user->profile && $user->profile->avatar && file_exists(public_path($user->profile->avatar))) {
                unlink(public_path($user->profile->avatar));
            }
        }
        
        Profile::updateOrCreate(
            ['user_id' => $user->id],
            $profileData
        );
        
        return redirect()->route('user.profile.edit')->with('success', 'Profile updated successfully.');
    }
    
    /**
     * Get states by country.
     */
    public function getStatesByCountry($countryId)
    {
        $states = State::where('country_id', $countryId)->get();
        return response()->json($states);
    }
}