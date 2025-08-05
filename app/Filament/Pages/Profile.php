<?php

namespace App\Filament\Pages;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class Profile extends Page implements HasForms, HasActions
{
    use InteractsWithActions;
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.profile';

    protected static bool $shouldRegisterNavigation = false;

    public User $user;
    
    public function mount()
    {
        $this->user = Auth::user();
    }

    public function deleteAction()
    {
        return Action::make('delete')
            ->label('Delete Account')
            ->requiresConfirmation()
            ->action(function () {
                Auth::logout();

                $this->user->delete();

                request()->session()->invalidate();
                request()->session()->regenerate();

                $this->redirect('/admin/login', navigate: true);
            });
    }

    public function updateAction()
    {
        return Action::make('update')
            ->label('Update Profile')
            ->fillForm(fn () => [
                'name' => $this->user->name,
                'email' => $this->user->email,
            ])
            ->form([
                Fieldset::make('Account Information')
                    ->schema([
                        TextInput::make('name')
                            ->required(),
                        TextInput::make('email')
                            ->unique(ignorable: $this->user)
                            ->email()
                            ->required(),
                    ]),
                Fieldset::make('Account Credentials')
                    ->schema([
                        TextInput::make('password')
                            ->password(),
                        TextInput::make('new_password')
                            ->password(),
                    ]),
            ])
            ->action(function (array $data): void {
                $message = 'Your account information has been updated successfully.';
                $this->user->name = $data['name'];
                $this->user->email = $data['email'];

                if ($data['password'] && $data['new_password']) {
                    if (Hash::check($data['password'], $this->user->password)) {
                        $this->user->password = $data['new_password'];
                        $message = 'Your account information and password have been updated successfully.';

                        $this->user->save();

                        request()->session()->invalidate();
                        Auth::login($this->user);
                        request()->session()->regenerate();
                    } else {
                        Notification::make()
                            ->title('Incorrect Current Password')
                            ->body('The current password you entered is incorrect. Please try again.')
                            ->danger()
                            ->send();
                
                        $this->halt();
                    }
                } else {
                    $this->user->save();
                }

                $this->redirect('/admin/profile');

                Notification::make()
                    ->title('User Info saved successfully!')
                    ->body($message)
                    ->success()
                    ->send();
            });
    }
}
