<?php

declare(strict_types=1);

/*
 * Resource method name for every operationId: [resource property, method].
 *
 * Names are chosen here rather than derived, so a new endpoint gets a
 * deliberate name: the generator fails on an operation missing from this map
 * and on an entry the spec no longer has.
 */

return [
    // tokens
    'createToken' => ['tokens', 'create'],
    'refreshToken' => ['tokens', 'refresh'],
    'verifyToken' => ['tokens', 'verify'],

    // otp
    'createOtp' => ['otp', 'create'],
    'getOtp' => ['otp', 'get'],
    'verifyOtp' => ['otp', 'verify'],

    // users
    'createUser' => ['users', 'create'],
    'getCurrentUser' => ['users', 'me'],
    'replaceCurrentUser' => ['users', 'replaceMe'],
    'updateCurrentUser' => ['users', 'updateMe'],
    'getUserSettings' => ['users', 'settings'],
    'replaceUserSettings' => ['users', 'replaceSettings'],
    'updateUserSettings' => ['users', 'updateSettings'],
    'listTimezones' => ['users', 'timezones'],
    'validatePassword' => ['users', 'validatePassword'],

    // addresses
    'listAddresses' => ['addresses', 'list'],
    'createAddress' => ['addresses', 'create'],
    'getAddress' => ['addresses', 'get'],
    'makeAddressPrimary' => ['addresses', 'makePrimary'],

    // phones
    'listPhones' => ['phones', 'list'],
    'createPhone' => ['phones', 'create'],
    'validatePhone' => ['phones', 'validate'],
    'getPhone' => ['phones', 'get'],
    'makePhonePrimary' => ['phones', 'makePrimary'],

    // emails
    'listEmails' => ['emails', 'list'],
    'createEmail' => ['emails', 'create'],
    'validateEmail' => ['emails', 'validate'],
    'confirmEmail' => ['emails', 'confirm'],
    'getEmail' => ['emails', 'get'],
    'makeEmailPrimary' => ['emails', 'makePrimary'],
    'sendEmailConfirmation' => ['emails', 'sendConfirmation'],

    // businesses
    'listBusinesses' => ['businesses', 'list'],
    'getBusiness' => ['businesses', 'get'],
    'listBusinessUsers' => ['businesses', 'listUsers'],

    // merchants
    'listMerchants' => ['merchants', 'list'],
    'searchMerchant' => ['merchants', 'search'],
    'getMerchantAsLowAs' => ['merchants', 'asLowAs'],
    'getMerchant' => ['merchants', 'get'],

    // classifications
    'listClassifications' => ['classifications', 'list'],
    'getClassification' => ['classifications', 'get'],

    // sources
    'listSources' => ['sources', 'list'],
    'getSource' => ['sources', 'get'],

    // transfers
    'listTransfers' => ['transfers', 'list'],
    'getTransfer' => ['transfers', 'get'],

    // products
    'listProducts' => ['products', 'list'],
    'getProduct' => ['products', 'get'],

    // categories
    'listCategories' => ['categories', 'list'],
    'getCategory' => ['categories', 'get'],

    // carts
    'createCart' => ['carts', 'create'],
    'getCart' => ['carts', 'get'],
    'replaceCart' => ['carts', 'replace'],
    'updateCart' => ['carts', 'update'],

    // leads
    'createLead' => ['leads', 'create'],
    'listLeads' => ['leads', 'list'],
    'getLead' => ['leads', 'get'],
    'replaceLead' => ['leads', 'replace'],
    'updateLead' => ['leads', 'update'],
    'copyLead' => ['leads', 'copy'],
    'pingLead' => ['leads', 'ping'],
    'reapplyLead' => ['leads', 'reapply'],
    'validateLead' => ['leads', 'validate'],

    // offers
    'listOffers' => ['offers', 'list'],
    'getOffer' => ['offers', 'get'],
    'applyOffer' => ['offers', 'apply'],
    'sdkAuthOffer' => ['offers', 'sdkAuth'],
    'sdkCallbackOffer' => ['offers', 'sdkCallback'],
    'getOfferSdkParams' => ['offers', 'sdkParams'],
    'sendOfferOtp' => ['offers', 'sendOtp'],
    'validateOfferOtp' => ['offers', 'validateOtp'],

    // loans
    'listLoans' => ['loans', 'list'],
    'getLoan' => ['loans', 'get'],
    'createLoanOrder' => ['loans', 'createOrder'],
    'sdkCallbackLoan' => ['loans', 'sdkCallback'],
    'getLoanSdkParams' => ['loans', 'sdkParams'],
    'refreshLoan' => ['loans', 'refresh'],

    // orders
    'listOrders' => ['orders', 'list'],
    'createOrder' => ['orders', 'create'],
    'getOrder' => ['orders', 'get'],
    'replaceOrder' => ['orders', 'replace'],
    'updateOrder' => ['orders', 'update'],
    'deleteOrder' => ['orders', 'delete'],
    'approveOrder' => ['orders', 'approve'],
    'cancelOrder' => ['orders', 'cancel'],
    'payOrder' => ['orders', 'pay'],
    'refundOrder' => ['orders', 'refund'],
    'sendOrder' => ['orders', 'send'],
    'shipOrder' => ['orders', 'ship'],
    'sdkCallbackOrder' => ['orders', 'sdkCallback'],
    'getOrderSdkParams' => ['orders', 'sdkParams'],

    // tasks
    'getTask' => ['tasks', 'get'],
];
