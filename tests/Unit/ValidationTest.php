<?php

namespace Tests\Unit;

use App\Http\Requests\SuggestSongRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class FormValidationTest extends TestCase
{
    /** @test */
    public function it_validates_youtube_url_format()
    {
        $rules = [
            'youtube_url' => [
                'required',
                'url',
                'regex:/^https?:\/\/(www\.)?(youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)[a-zA-Z0-9_-]{11}/',
            ],
        ];

        // Valid URLs
        $validUrls = [
            'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'https://youtube.com/watch?v=dQw4w9WgXcQ',
            'https://youtu.be/dQw4w9WgXcQ',
            'https://www.youtube.com/embed/dQw4w9WgXcQ',
        ];

        foreach ($validUrls as $url) {
            $validator = Validator::make(['youtube_url' => $url], $rules);
            $this->assertTrue($validator->passes(), "URL should be valid: {$url}");
        }

        // Invalid URLs
        $invalidUrls = [
            'https://vimeo.com/123456',
            'https://example.com/video',
            'not-a-url',
            'https://youtube.com/invalid',
            '',
        ];

        foreach ($invalidUrls as $url) {
            $validator = Validator::make(['youtube_url' => $url], $rules);
            $this->assertTrue($validator->fails(), "URL should be invalid: {$url}");
        }
    }

    /** @test */
    public function it_validates_email_format()
    {
        $rules = ['email' => 'required|email'];

        // Valid emails
        $validEmails = [
            'test@example.com',
            'user@domain.org',
            'admin@company.co.uk',
        ];

        foreach ($validEmails as $email) {
            $validator = Validator::make(['email' => $email], $rules);
            $this->assertTrue($validator->passes(), "Email should be valid: {$email}");
        }

        // Invalid emails
        $invalidEmails = [
            'invalid-email',
            '@domain.com',
            'user@',
            'not-an-email',
        ];

        foreach ($invalidEmails as $email) {
            $validator = Validator::make(['email' => $email], $rules);
            $this->assertTrue($validator->fails(), "Email should be invalid: {$email}");
        }
    }

    /** @test */
    public function it_validates_password_confirmation()
    {
        $rules = [
            'password' => 'required|min:8|confirmed',
        ];

        // Valid password with confirmation
        $data = [
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->passes());

        // Invalid password confirmation
        $data = [
            'password' => 'password123',
            'password_confirmation' => 'differentpassword',
        ];

        $validator = Validator::make($data, $rules);
        $this->assertTrue($validator->fails());
    }
}
