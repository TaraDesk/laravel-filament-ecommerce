<?php

namespace App\Filament\Pages;

use App\Models\Customer;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AddCustomer extends Page
{
    protected static ?string $navigationLabel = 'Add Customer';

    protected static ?string $navigationIcon = 'heroicon-o-user-plus';

    protected static ?string $navigationGroup = 'Management';

    protected static string $view = 'filament.pages.add-customer';

    public string $name;
    public string $email;
    public string $password;
    public string|null $phone;
    public string|null $address;
    public bool $is_admin = false;

    protected function rules() 
    {
        return [
            'name' => ['required', 'string', 'min:8'],
            'email' => ['required', 'email', 'unique:customers'],
            'password' => ['required', 'string', Password::min(8)->numbers()],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'min:11']
        ];
    }

    public function save()
    {
        $this->validate();
    
        Customer::create($this->pull());

        $this->redirect('/admin/customer-records', navigate: true);

        Notification::make()
            ->title('Customer saved successfully!')
            ->success()
            ->send();
    }
}
