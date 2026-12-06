<?php

/**
 * Generated from spec/openapi.json by `composer generate`. Do not edit.
 */

declare(strict_types=1);

namespace PayPossible;

use PayPossible\Auth\Credentials;
use PayPossible\Http\Transport;
use PayPossible\Resource\Addresses;
use PayPossible\Resource\Businesses;
use PayPossible\Resource\Carts;
use PayPossible\Resource\Categories;
use PayPossible\Resource\Classifications;
use PayPossible\Resource\Emails;
use PayPossible\Resource\Leads;
use PayPossible\Resource\Loans;
use PayPossible\Resource\Merchants;
use PayPossible\Resource\Offers;
use PayPossible\Resource\Orders;
use PayPossible\Resource\Otp;
use PayPossible\Resource\Phones;
use PayPossible\Resource\Products;
use PayPossible\Resource\Sources;
use PayPossible\Resource\Tasks;
use PayPossible\Resource\Tokens;
use PayPossible\Resource\Transfers;
use PayPossible\Resource\Users;

/**
 * The PayPossible V2 API client.
 *
 *     $paypossible = new PayPossible(new TokenAuth($token));
 *     $lead = $paypossible->leads->get($id);
 *
 * Pass ClientOptions to use staging, your own PSR-18 HTTP client, or to add
 * your application to the User-Agent.
 */
final class PayPossible
{
    public readonly Tokens $tokens;
    public readonly Otp $otp;
    public readonly Users $users;
    public readonly Addresses $addresses;
    public readonly Phones $phones;
    public readonly Emails $emails;
    public readonly Businesses $businesses;
    public readonly Merchants $merchants;
    public readonly Classifications $classifications;
    public readonly Sources $sources;
    public readonly Transfers $transfers;
    public readonly Products $products;
    public readonly Categories $categories;
    public readonly Carts $carts;
    public readonly Leads $leads;
    public readonly Offers $offers;
    public readonly Loans $loans;
    public readonly Orders $orders;
    public readonly Tasks $tasks;

    public function __construct(Credentials $credentials, ClientOptions $options = new ClientOptions())
    {
        $transport = new Transport($credentials, $options);

        $this->tokens = new Tokens($transport);
        $this->otp = new Otp($transport);
        $this->users = new Users($transport);
        $this->addresses = new Addresses($transport);
        $this->phones = new Phones($transport);
        $this->emails = new Emails($transport);
        $this->businesses = new Businesses($transport);
        $this->merchants = new Merchants($transport);
        $this->classifications = new Classifications($transport);
        $this->sources = new Sources($transport);
        $this->transfers = new Transfers($transport);
        $this->products = new Products($transport);
        $this->categories = new Categories($transport);
        $this->carts = new Carts($transport);
        $this->leads = new Leads($transport);
        $this->offers = new Offers($transport);
        $this->loans = new Loans($transport);
        $this->orders = new Orders($transport);
        $this->tasks = new Tasks($transport);
    }
}
