<?php

namespace Tests\Feature;

use Tests\TestCase;

class ChatbotTest extends TestCase
{
    public function test_answers_english_faq_question(): void
    {
        $this->postJson('/chatbot/message', ['message' => 'How do I apply?', 'locale' => 'en'])
            ->assertOk()
            ->assertJsonPath('answer', 'Choose a product and send the request form. An advisor will contact you.');
    }

    public function test_answers_swahili_faq_question(): void
    {
        $this->postJson('/chatbot/message', ['message' => 'Naombaje?', 'locale' => 'sw'])
            ->assertOk()
            ->assertJsonPath('answer', 'Chagua bidhaa kisha tuma fomu ya ombi. Mshauri atawasiliana nawe.');
    }

    public function test_answers_product_question(): void
    {
        $this->postJson('/chatbot/message', ['message' => 'Tell me about business loans', 'locale' => 'en'])
            ->assertOk()
            ->assertJsonPath('answer', 'Business Loans. Funding to stock up, expand or manage cash flow. Use the contact form to ask an advisor about it.');
    }

    public function test_answers_calculator_question(): void
    {
        $this->postJson('/chatbot/message', ['message' => 'What is my monthly payment?', 'locale' => 'en'])
            ->assertOk()
            ->assertJsonPath('answer', 'The loan calculator gives an illustrative monthly payment using an 18% yearly rate. Final rates and fees depend on the approved offer.');
    }

    public function test_greeting_returns_welcome_message(): void
    {
        $this->postJson('/chatbot/message', ['message' => 'Hello!', 'locale' => 'en'])
            ->assertOk()
            ->assertJsonPath('answer', 'Hello! I can answer questions about our products, applying, rates and documents. What would you like to know?');
    }

    public function test_unknown_question_returns_fallback(): void
    {
        $this->postJson('/chatbot/message', ['message' => 'xylophone quantum', 'locale' => 'en'])
            ->assertOk()
            ->assertJsonPath('answer', 'I am not sure about that. Try asking about savings, loans, insurance, investments, rates or documents, or use the contact form to reach an advisor.');
    }

    public function test_missing_message_is_rejected(): void
    {
        $this->postJson('/chatbot/message', ['locale' => 'en'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('message');
    }

    public function test_unsupported_locale_is_rejected(): void
    {
        $this->postJson('/chatbot/message', ['message' => 'How do I apply?', 'locale' => 'fr'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('locale');
    }

    public function test_repeated_messages_are_rate_limited(): void
    {
        $payload = ['message' => 'How do I apply?', 'locale' => 'en'];

        for ($attempt = 0; $attempt < 20; $attempt++) {
            $this->postJson('/chatbot/message', $payload)->assertOk();
        }

        $this->postJson('/chatbot/message', $payload)->assertStatus(429);
    }

    public function test_home_page_renders_bottom_chat_composer(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('id="chatbot"', $html);
        $this->assertStringContainsString('id="chat-input"', $html);
        $this->assertStringContainsString('data-endpoint="/chatbot/message"', $html);
    }
}
