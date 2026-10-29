<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function showRegistrationForm(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $linkableCustomer = Customer::query()
            ->where('email', $request->input('email'))
            ->whereNull('account_id')
            ->first();

        $uniqueCustomerEmail = Rule::unique('customers', 'email');
        $uniqueCustomerPhone = Rule::unique('customers', 'phone');
        if ($linkableCustomer) {
            $uniqueCustomerEmail->ignore($linkableCustomer->customer_id, 'customer_id');
            $uniqueCustomerPhone->ignore($linkableCustomer->customer_id, 'customer_id');
        }

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'email',
                'regex:/^[A-Z0-9._%+-]+@gmail\.com$/i',
                'max:100',
                Rule::unique('accounts', 'email'),
                $uniqueCustomerEmail,
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                'regex:/^\+?[0-9\s().-]{7,20}$/',
                Rule::unique('accounts', 'phone'),
                $uniqueCustomerPhone,
            ],
            'password' => ['required', 'string', 'confirmed'],
        ], [
            'full_name.required' => 'Vui lòng nhập họ và tên.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.regex' => 'Vui lòng sử dụng địa chỉ email @gmail.com.',
            'email.unique' => 'Email này đã được sử dụng.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.regex' => 'Số điện thoại không đúng định dạng.',
            'phone.unique' => 'Số điện thoại này đã được sử dụng.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
        ]);

        $username = $this->makeUsername($validated['email']);
        $account = DB::transaction(function () use ($validated, $username): Account {
            $customer = Customer::query()
                ->where('email', $validated['email'])
                ->lockForUpdate()
                ->first();

            if ($customer?->account_id !== null) {
                throw ValidationException::withMessages([
                    'email' => 'Email này đã được sử dụng.',
                ]);
            }

            $account = Account::create([
                'username' => $username,
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'status' => true,
                'is_super_admin' => false,
            ]);

            if ($customer) {
                $customer->account()->associate($account);
                $customer->save();
            }

            return $account;
        });

        Auth::login($account);
        $request->session()->regenerate();

        $intendedUrl = $request->session()->get('url.intended');
        if ($intendedUrl && parse_url($intendedUrl, PHP_URL_PATH) === route('cart.store', [], false)) {
            return to_route('cart.index')->with('success', 'Tạo tài khoản thành công.');
        }

        return redirect()->intended(route('seasarstore'))
            ->with('success', 'Tạo tài khoản thành công.');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['status'] = true;

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Email hoặc mật khẩu không đúng.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $account = Auth::user();

        if ($account instanceof Account && $account->isAdmin()) {
            return to_route('admin.dashboard');
        }

        $intendedUrl = $request->session()->get('url.intended');
        if ($intendedUrl && parse_url($intendedUrl, PHP_URL_PATH) === route('cart.store', [], false)) {
            return to_route('cart.index');
        }

        return redirect()->intended(route('seasarstore'));
    }

    private function makeUsername(string $email): string
    {
        $usernameBase = Str::slug(Str::before($email, '@'), '.');
        $usernameBase = substr($usernameBase !== '' ? $usernameBase : 'customer', 0, 40);
        $username = $usernameBase;
        $suffix = 2;

        while (Account::query()->where('username', $username)->exists()) {
            $username = $usernameBase.'.'.$suffix;
            $suffix++;
        }

        return $username;
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login');
    }
}
