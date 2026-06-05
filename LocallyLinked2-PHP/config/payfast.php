<?php
// payfast sandbox credentials (from their docs)
// using sandbox for testing payments in class project

define('PAYFAST_MERCHANT_ID', '10049843');
define('PAYFAST_MERCHANT_KEY', 'p2f9dr3jd9mkp');
define('PAYFAST_PASSPHRASE', '');
define('PAYFAST_PROCESS_URL', 'https://sandbox.payfast.co.za/eng/process');
define('PAYFAST_VALIDATE_URL', 'https://sandbox.payfast.co.za/eng/query/validate');
define('PAYFAST_IS_SANDBOX', strpos(PAYFAST_PROCESS_URL, 'sandbox.') !== false);
