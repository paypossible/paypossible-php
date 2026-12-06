<?php

declare(strict_types=1);

namespace PayPossible\Support;

/**
 * Marks an optional request field as not sent.
 *
 * The API treats an omitted field and a `null` field differently: in an
 * update, an omitted field is left unchanged while `null` clears it. Request
 * objects default their optional fields to `Omit::Value`, and the JSON
 * encoder leaves those keys out of the payload.
 */
enum Omit
{
    case Value;
}
