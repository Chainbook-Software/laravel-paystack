<?php

// Example usage of Chainbook Paystack Package

// 1. Using the Facade
use Chainbook\Paystack\Facades\Paystack;

// 2. Initialize a transaction
$transactionData = [
    'email' => 'customer@example.com',
    'amount' => 500000, // Amount in kobo (5000 NGN)
    'reference' => 'unique-transaction-reference',
    'callback_url' => 'https://yourapp.com/paystack/callback',
    'metadata' => [
        'custom_fields' => [
            [
                'display_name' => 'Order ID',
                'variable_name' => 'order_id',
                'value' => '123456'
            ]
        ]
    ]
];

$response = Paystack::initializeTransaction($transactionData);

// Check if initialization was successful
if ($response['status']) {
    $authorizationUrl = $response['data']['authorization_url'];
    // Redirect user to Paystack payment page
    return redirect($authorizationUrl);
}

// 3. Verify a transaction (typically in a webhook or callback)
$reference = 'unique-transaction-reference';
$verification = Paystack::verifyTransaction($reference);

if ($verification['status'] && $verification['data']['status'] === 'success') {
    // Payment was successful
    $amount = $verification['data']['amount'] / 100; // Convert from kobo to NGN
    // Process the successful payment
}

// 4. Create a customer
$customerData = [
    'email' => 'customer@example.com',
    'first_name' => 'John',
    'last_name' => 'Doe',
    'phone' => '+2348012345678'
];

$customer = Paystack::createCustomer($customerData);

// 5. List transactions
$transactions = Paystack::listTransactions([
    'perPage' => 50,
    'page' => 1
]);

// 6. Using dependency injection
use Chainbook\Paystack\Paystack;

class PaymentController extends Controller
{
    protected $paystack;

    public function __construct(Paystack $paystack)
    {
        $this->paystack = $paystack;
    }

    public function initializePayment(Request $request)
    {
        $response = $this->paystack->initializeTransaction([
            'email' => $request->email,
            'amount' => $request->amount * 100, // Convert to kobo
            'reference' => uniqid('payment-'),
            'callback_url' => route('payment.callback'),
        ]);

        return response()->json($response);
    }
}

// 7. Webhook handling
Route::post('/paystack/webhook', function (Request $request) {
    $payload = $request->getContent();
    $signature = $request->header('X-Paystack-Signature');

    // Verify webhook signature
    $secret = config('paystack.webhook_secret');
    $computedSignature = hash_hmac('sha512', $payload, $secret);

    if ($signature !== $computedSignature) {
        return response('Invalid signature', 400);
    }

    $event = json_decode($payload, true);

    switch ($event['event']) {
        case 'charge.success':
            // Handle successful charge
            $reference = $event['data']['reference'];
            $verification = Paystack::verifyTransaction($reference);

            if ($verification['status']) {
                // Process successful payment
                Log::info('Payment successful', $verification['data']);
            }
            break;

        case 'transfer.success':
            // Handle successful transfer
            Log::info('Transfer successful', $event['data']);
            break;
    }

    return response('Webhook received', 200);
});
