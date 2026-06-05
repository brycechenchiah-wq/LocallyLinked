<?php
// payfast payment integration
// followed the sandbox docs for signature + form fields

require_once __DIR__ . '/../config/payfast.php';

function payfastGenerateSignature(array $data, ?string $passPhrase = null): string
{
    $pfOutput = '';

    // build the string payfast wants then md5 it
    foreach ($data as $key => $val) {
        if ($key === 'signature') {
            continue;
        }
        if ($val !== '' && $val !== null) {
            $pfOutput .= $key . '=' . urlencode(trim((string) $val)) . '&';
        }
    }

    $getString = substr($pfOutput, 0, -1);

    if ($passPhrase !== null && $passPhrase !== '') {
        $getString .= '&passphrase=' . urlencode(trim($passPhrase));
    }

    return md5($getString);
}

function payfastBuyerEmail(array $user): string
{
    $userEmail = strtolower(trim($user['email']));

    // payfast gave me a 400 error when buyer email = merchant email
    // so in sandbox i just use a fake buyer email instead
    if (PAYFAST_IS_SANDBOX) {
        return 'buyer' . (int) $user['id'] . '@locallylinked.test';
    }

    return $userEmail;
}

function payfastBuildPaymentData(array $order, array $user, string $itemName): array
{
    $base = baseUrl();

    $data = [
        'merchant_id' => PAYFAST_MERCHANT_ID,
        'merchant_key' => PAYFAST_MERCHANT_KEY,
        'return_url' => $base . '/payfast/return.php',
        'cancel_url' => $base . '/payfast/cancel.php',
        'notify_url' => $base . '/payfast/notify.php',
        'name_first' => $user['username'],
        'email_address' => payfastBuyerEmail($user),
        'm_payment_id' => $order['m_payment_id'],
        'amount' => number_format((float) $order['amount'], 2, '.', ''),
        'item_name' => substr($itemName, 0, 100),
        'item_description' => 'LocallyLinked order ' . $order['m_payment_id'],
        'custom_str1' => substr($user['email'], 0, 255),
    ];

    $passphrase = PAYFAST_PASSPHRASE !== '' ? PAYFAST_PASSPHRASE : null;
    $data['signature'] = payfastGenerateSignature($data, $passphrase);

    return $data;
}

// checks the payment notification from payfast is legit
function payfastValidateItn(array $pfData): bool
{
    $pfParamString = '';
    foreach ($pfData as $key => $val) {
        if ($key !== 'signature') {
            $pfParamString .= $key . '=' . urlencode($val) . '&';
        }
    }
    $pfParamString = substr($pfParamString, 0, -1);

    if (PAYFAST_PASSPHRASE !== '') {
        $pfParamString .= '&passphrase=' . urlencode(trim(PAYFAST_PASSPHRASE));
    }

    $calculatedSignature = md5($pfParamString);

    if (!isset($pfData['signature']) || $calculatedSignature !== $pfData['signature']) {
        return false;
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, PAYFAST_VALIDATE_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $pfParamString);
    $response = curl_exec($ch);
    curl_close($ch);

    return trim((string) $response) === 'VALID';
}
