<?php

namespace Tests\Feature;

use Tests\TestCase;

class SabibuFinancialPageTest extends TestCase
{
    public function test_home_page_renders_sections_in_page_order(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $positions = array_map(
            fn (string $id): int|false => strpos($html, 'id="'.$id.'"'),
            ['home', 'products', 'calc', 'steps', 'faq', 'contact'],
        );

        foreach ($positions as $position) {
            $this->assertIsInt($position);
        }

        for ($index = 1; $index < count($positions); $index++) {
            $this->assertLessThan($positions[$index], $positions[$index - 1]);
        }
    }

    public function test_home_page_renders_product_category_cards(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Savings Plans')
            ->assertSee('Business Loans')
            ->assertSee('Insurance Cover')
            ->assertSee('Investment Options')
            ->assertSee('Ask about this');
    }

    public function test_home_page_renders_steps_and_faq_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Choose a product')
            ->assertSee('How do I apply?');
    }
}
