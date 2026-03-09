<?php

namespace Chainbook\Paystack;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class Paystack
{
    protected $client;
    protected $secretKey;
    protected $publicKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->secretKey = config('paystack.secret_key');
        $this->publicKey = config('paystack.public_key');
        $this->baseUrl = config('paystack.base_url', 'https://api.paystack.co');

        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
    }

    /**
     * Initialize a transaction
     */
    public function initializeTransaction($data)
    {
        return $this->makeRequest('POST', '/transaction/initialize', $data);
    }

    /**
     * Verify a transaction
     */
    public function verifyTransaction($reference)
    {
        return $this->makeRequest('GET', "/transaction/verify/{$reference}");
    }

    /**
     * List transactions
     */
    public function listTransactions($params = [])
    {
        return $this->makeRequest('GET', '/transaction', $params);
    }

    /**
     * Fetch a transaction
     */
    public function fetchTransaction($id)
    {
        return $this->makeRequest('GET', "/transaction/{$id}");
    }

    /**
     * Charge authorization
     */
    public function chargeAuthorization($data)
    {
        return $this->makeRequest('POST', '/transaction/charge_authorization', $data);
    }

    /**
     * Create customer
     */
    public function createCustomer($data)
    {
        return $this->makeRequest('POST', '/customer', $data);
    }

    /**
     * List customers
     */
    public function listCustomers($params = [])
    {
        return $this->makeRequest('GET', '/customer', $params);
    }

    /**
     * Fetch customer
     */
    public function fetchCustomer($id)
    {
        return $this->makeRequest('GET', "/customer/{$id}");
    }

    /**
     * Update customer
     */
    public function updateCustomer($id, $data)
    {
        return $this->makeRequest('PUT', "/customer/{$id}", $data);
    }

    /**
     * Create plan
     */
    public function createPlan($data)
    {
        return $this->makeRequest('POST', '/plan', $data);
    }

    /**
     * List plans
     */
    public function listPlans($params = [])
    {
        return $this->makeRequest('GET', '/plan', $params);
    }

    /**
     * Fetch plan
     */
    public function fetchPlan($id)
    {
        return $this->makeRequest('GET', "/plan/{$id}");
    }

    /**
     * Create subscription
     */
    public function createSubscription($data)
    {
        return $this->makeRequest('POST', '/subscription', $data);
    }

    /**
     * List subscriptions
     */
    public function listSubscriptions($params = [])
    {
        return $this->makeRequest('GET', '/subscription', $params);
    }

    /**
     * Get public key
     */
    public function getPublicKey()
    {
        return $this->publicKey;
    }

    /**
     * Make HTTP request to Paystack API
     */
    protected function makeRequest($method, $endpoint, $data = [])
    {
        try {
            $options = [];

            if (!empty($data) && $method === 'GET') {
                $options['query'] = $data;
            } elseif (!empty($data)) {
                $options['json'] = $data;
            }

            $response = $this->client->request($method, $endpoint, $options);

            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                return json_decode($e->getResponse()->getBody()->getContents(), true);
            }

            return [
                'status' => false,
                'message' => $e->getMessage(),
            ];
        }
    }
}
