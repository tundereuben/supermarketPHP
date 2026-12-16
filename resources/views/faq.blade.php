<x-layouts.app title="FAQ - Supermarket@Home">
    <main class="container mx-auto px-4 py-14 max-w-4xl">
        <h1 class="text-4xl font-black text-gray-900">Frequently Asked Questions</h1>
        @php
            $faqSections = [
                'Ordering & Delivery' => [
                    [
                        'question' => 'How does delivery work?',
                        'answer' => 'Once you place your order online or finalize it with our team via WhatsApp, we carefully pack your groceries and dispatch them straight to your doorstep. You can also call or message us on +234 810 298 4114 for updates on your delivery status.',
                    ],
                    [
                        'question' => 'Is there a fee for delivery?',
                        'answer' => 'Delivery is free on orders above ₦50,000. For orders below ₦50,000, a standard delivery fee is calculated at checkout based on your delivery location.',
                    ],
                    [
                        'question' => 'How long does delivery take?',
                        'answer' => 'Orders placed earlier in the day are typically eligible for same-day delivery, while evening orders are delivered the next morning. Exact delivery windows are confirmed as soon as your order is processed.',
                    ],
                    [
                        'question' => 'Do I need an account to place an order?',
                        'answer' => 'You can browse products and food baskets freely, and creating an account lets you save your delivery details, track orders, and keep a wishlist of your favorite items for faster reordering.',
                    ],
                ],
                'Food Baskets & Products' => [
                    [
                        'question' => 'What are Food Baskets, and can I subscribe to them?',
                        'answer' => 'Our Food Baskets are curated bundles of everyday kitchen staples—like rice, cooking oil, beverages, and pantry essentials—designed to save you time and money. You can order them as a one-off purchase or arrange recurring monthly deliveries through our Food Baskets page.',
                    ],
                    [
                        'question' => 'Can I customize the items in a Food Basket?',
                        'answer' => 'Yes. If you want to swap an item or adjust quantities in a curated basket, add your preferences before finalizing your order or reach out to our team on WhatsApp and we will tailor it for you.',
                    ],
                    [
                        'question' => 'Are product prices up to date?',
                        'answer' => 'Yes, all prices listed on our store reflect current retail rates in Naira (₦). Promotional discounts and bundle savings on Food Baskets are updated regularly.',
                    ],
                ],
                'Payments, Freshness & Support' => [
                    [
                        'question' => 'What payment methods do you accept?',
                        'answer' => 'We accept instant bank transfers and debit card payments. Once your order is confirmed, you will receive clear payment details and an itemized summary before dispatch.',
                    ],
                    [
                        'question' => 'What if an item arrives damaged or missing?',
                        'answer' => 'We inspect every order before dispatch to ensure freshness and accuracy. If anything is missing or arrives in poor condition, contact us within 24 hours at +234 810 298 4114 and we will arrange a prompt replacement or refund.',
                    ],
                ],
            ];
            $questionNumber = 0;
        @endphp

        @foreach ($faqSections as $section => $questions)
            <section class="mt-8">
                <h2 class="text-2xl font-black text-gray-900">{{ $section }}</h2>
                <div class="mt-4 space-y-4">
                    @foreach ($questions as $item)
                        <details class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm">
                            <summary class="font-bold text-gray-900 cursor-pointer">
                                {{ ++$questionNumber }}. {{ $item['question'] }}
                            </summary>
                            <p class="text-sm text-gray-500 mt-3">{{ $item['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
            </section>
        @endforeach
    </main>
</x-layouts.app>
