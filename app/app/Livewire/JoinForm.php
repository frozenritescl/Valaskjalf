<?php

namespace App\Livewire;

use App\Actions\SubmitShopApplication;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

/** /sumate: how joining works + the shop application form. */
#[Layout('components.layouts.site')]
class JoinForm extends Component
{
    public string $contact_name = '';

    public string $email = '';

    public string $shop_name = '';

    public string $category = '';

    public string $commune = '';

    public string $instagram = '';

    public string $message = '';

    /** Honeypot: real people never see or fill this field. */
    public string $website = '';

    public bool $sent = false;

    #[Computed]
    public function categories(): array
    {
        return Category::query()->ordered()->pluck('name')->all();
    }

    protected function rules(): array
    {
        return [
            'contact_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:191'],
            'shop_name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', Rule::in($this->categories)],
            'commune' => ['required', 'string', 'max:100'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function validationAttributes(): array
    {
        return [
            'contact_name' => 'tu nombre',
            'email' => 'correo',
            'shop_name' => 'nombre de la tienda',
            'category' => 'rubro',
            'commune' => 'comuna',
            'message' => 'mensaje',
        ];
    }

    public function submit(SubmitShopApplication $submit): void
    {
        $data = $this->validate();

        if ($this->website !== '') {
            $this->sent = true;

            return;
        }

        $key = 'join-form:'.request()->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $this->addError('form', 'Recibimos varias solicitudes seguidas. Intenta de nuevo en unos minutos.');

            return;
        }

        RateLimiter::hit($key, 600);

        $data['instagram'] = $data['instagram'] !== '' ? '@'.ltrim($data['instagram'], '@ ') : null;
        $data['message'] = $data['message'] !== '' ? $data['message'] : null;

        $submit->handle($data, request()->ip());

        $this->reset(['contact_name', 'email', 'shop_name', 'category', 'commune', 'instagram', 'message']);
        $this->sent = true;
    }

    public function render(): View
    {
        return view('livewire.join-form')
            ->layoutData(['title' => setting('join_title', 'Súmate'), 'description' => setting('join_intro')]);
    }
}
