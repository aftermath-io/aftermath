<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NotificationIntegrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'provider' => ['required', 'string', Rule::in(['slack', 'teams'])],
            'name' => ['required', 'string', 'max:255'],
            'webhook_url' => [$this->route('notification') ? 'nullable' : 'required', 'url', 'max:2048'],
            'enabled' => ['present', 'boolean'],
            'notify_on_exception_event' => ['present', 'boolean'],
            'notify_on_new_issue' => ['present', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'enabled' => $this->boolean('enabled'),
            'notify_on_exception_event' => $this->boolean('notify_on_exception_event'),
            'notify_on_new_issue' => $this->boolean('notify_on_new_issue'),
        ]);
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $url = $this->string('webhook_url')->toString();

                if ($url !== '' && ! $this->isProviderWebhookUrl($this->string('provider')->toString(), $url)) {
                    $validator->errors()->add('webhook_url', 'Enter a valid webhook URL for the selected provider.');
                }
            },
        ];
    }

    private function isProviderWebhookUrl(string $provider, string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        if ($scheme !== 'https') {
            return false;
        }

        return match ($provider) {
            'slack' => $host === 'hooks.slack.com',
            'teams' => str_ends_with($host, '.webhook.office.com') || str_ends_with($host, '.logic.azure.com'),
            default => false,
        };
    }
}
