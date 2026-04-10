<?php

namespace Database\Factories;

use App\Models\Card;
use App\Models\PaymentLink;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentLinkFactory extends Factory
{
    protected $model = PaymentLink::class;

    public function definition(): array
    {
        return [
            'card_id' => Card::factory(),
            'title' => $this->faker->word() . ' Payment',
            'amount' => $this->faker->randomFloat(2, 10, 1000),
            'currency' => 'INR',
            'description' => $this->faker->sentence(),
            'payment_type' => 'upi',
            'upi_id' => $this->faker->numerify('##########@upi'),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function stripe(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_type' => 'card',
            'stripe_link' => 'https://buy.stripe.com/test',
        ]);
    }

    public function razorpay(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_type' => 'card',
            'razorpay_link' => 'https://razorpay.io/test',
        ]);
    }
}
