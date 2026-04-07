<?php

use Aws\Credentials\CredentialProvider;
use Aws\SecretsManager\SecretsManagerClient;
use Aws\Exception\AwsException;

    if(env('APP_ENV') != 'local'){
        
        $provider = CredentialProvider::instanceProfile();


        $client = new SecretsManagerClient([
            'credentials' => $provider,
            'version' => 'latest',
            'region' => env('AWS_DEFAULT_REGION')
        ]);


        try {
            $result = $client->getSecretValue([
                'SecretId' => env('MAIL_SECRETMANAGER_SECRETID'),
            ]);

        } catch ( AwsException $e ) {
            $error = $e->getAwsErrorCode();
            if ( $error == 'DecryptionFailureException' ) { // Can't decrypt the protected secret text using the provided AWS KMS key.
                throw $e;
            }
            if ( $error == 'InternalServiceErrorException' ) { // An error occurred on the server side.
                throw $e;
            }
            if ( $error == 'InvalidParameterException' ) { // Invalid parameter value.
                throw $e;
            }
            if ( $error == 'InvalidRequestException' ) { // Parameter value is not valid for the current state of the resource.
                throw $e;
            }
            if ( $error == 'ResourceNotFoundException' ) { // Requested resource not found
                throw $e;
            }
        }

        // Decrypts secret using the associated KMS CMK, depends on whether the secret is a string or binary.
        if ( isset( $result[ 'SecretString' ] ) ) {
            $secret = $result[ 'SecretString' ];
        } else {
            $secret = isset($result[ 'SecretBinary' ]) ? base64_decode( $result[ 'SecretBinary' ] ) : '';
        }

        // Decode the secret json
        $secrets = json_decode( $secret, true );

        $mailDriver = $secrets['MAIL_DRIVER'];
        $mailHost = $secrets['MAIL_HOST'];
        $mailPort = $secrets['MAIL_PORT'];
        $mailFromAddress = $secrets['MAIL_FROM_ADDRESS'];
        $mailFromName = $secrets['MAIL_FROM_NAME'];
        $mailEncryption = $secrets['MAIL_ENCRYPTION'];
        $username = $secrets['MAIL_USERNAME'];
        $password = $secrets['MAIL_PASSWORD'];

    }else{
        $mailDriver = env('MAIL_DRIVER', 'smtp');
        $mailHost = env('MAIL_HOST');
        $mailPort = env('MAIL_PORT');
        $mailFromAddress = env('MAIL_FROM_ADDRESS', 'info@cloudmedx.com');
        $mailFromName = env('MAIL_FROM_NAME', 'Cloudmedx');
        $mailEncryption = env('MAIL_ENCRYPTION', 'tls');
        $username = env('MAIL_USERNAME');
        $password = env('MAIL_PASSWORD');
    }


return [

    /*
    |--------------------------------------------------------------------------
    | Default Mailer
    |--------------------------------------------------------------------------
    |
    | This option controls the default mailer that is used to send any email
    | messages sent by your application. Alternative mailers may be setup
    | and used as needed; however, this mailer will be used by default.
    |
    */

    'default' => $mailDriver,

    /*
    |--------------------------------------------------------------------------
    | Mailer Configurations
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the mailers used by your application plus
    | their respective settings. Several examples have been configured for
    | you and you are free to add your own as your application requires.
    |
    | Laravel supports a variety of mail "transport" drivers to be used while
    | sending an e-mail. You will specify which one you are using for your
    | mailers below. You are free to add additional mailers as required.
    |
    | Supported: "smtp", "sendmail", "mailgun", "ses",
    |            "postmark", "log", "array"
    |
    */

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'host' => $mailHost,
            'port' => $mailPort,
            'encryption' => $mailEncryption,
            'username' => $username,
            'password' => $password,
            'timeout' => null,
            'auth_mode' => null,
        ],

        'ses' => [
            'transport' => 'ses',
        ],

        'mailgun' => [
            'transport' => 'mailgun',
        ],

        'postmark' => [
            'transport' => 'postmark',
        ],

        'sendmail' => [
            'transport' => 'sendmail',
            'path' => '/usr/sbin/sendmail -bs',
        ],

        'log' => [
            'transport' => 'log',
            'channel' => env('MAIL_LOG_CHANNEL'),
        ],

        'array' => [
            'transport' => 'array',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Global "From" Address
    |--------------------------------------------------------------------------
    |
    | You may wish for all e-mails sent by your application to be sent from
    | the same address. Here, you may specify a name and address that is
    | used globally for all e-mails that are sent by your application.
    |
    */

    'from' => [
        'address' => $mailFromAddress,
        'name' => $mailFromName,
    ],

    /*
    |--------------------------------------------------------------------------
    | Markdown Mail Settings
    |--------------------------------------------------------------------------
    |
    | If you are using Markdown based email rendering, you may configure your
    | theme and component paths here, allowing you to customize the design
    | of the emails. Or, you may simply stick with the Laravel defaults!
    |
    */

    'markdown' => [
        'theme' => 'default',

        'paths' => [
            resource_path('views/vendor/mail'),
        ],
    ],

];
