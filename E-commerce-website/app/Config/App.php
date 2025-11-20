<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    /**
     * ----------
     * Base Site URL
     * ----------
     *
     * URL to your CodeIgniter root. Typically this will be your base URL,
     * WITH a trailing slash:
     *
     *    http://example.com/
     *
     * If this is not set then CodeIgniter will try to guess the protocol and path
     * your installation, but since this can sometimes be inaccurate, I recommend you
     * explicitly define it
     */
    public string $baseURL = 'http://localhost:8080/';

    /**
     * ----------
     * Index File
     * ----------
     *
     * Typically this will be your index.php file, unless you've renamed it to
     * something else. If you are using mod_rewrite to remove the page set this
     * variable so that it is blank.
     */
    public string $indexPage = '';

    /**
     * ----------
     * URI Protocol
     * ----------
     *
     * This item determines which server global should be used to retrieve the
     * URI string.  The default setting of 'REQUEST_URI' works for most servers.
     * If your links do not work, try one of the other delicious flavors:
     *
     * 'REQUEST_URI'    Uses $_SERVER['REQUEST_URI']
     * 'QUERY_STRING'   Uses $_SERVER['QUERY_STRING']
     * 'PATH_INFO'      Uses $_SERVER['PATH_INFO']
     *
     * WARNING: If you set this incorrectly, CodeIgniter will not work properly.
     */
    public string $uriProtocol = 'REQUEST_URI';

    /**
     * ----------
     * Default Locale
     * ----------
     *
     * The Locale roughly represents the language and location that your visitor
     * is viewing the site from. It affects the language strings and other
     * strings (like currency markers, numbers, etc), that your program
     * should run under for this request.
     */
    public string $defaultLocale = 'en';

    /**
     * ----------
     * Negotiate Locale
     * ----------
     *
     * If true, the current Locale will be determined by the "Accept-Language"
     * header in the request header. If false, no automatic negotiation will
     * occur.
     */
    public bool $negotiateLocale = false;

    /**
     * ----------
     * Supported Locales
     * ----------
     *
     * If $negotiateLocale is true, this array lists the locales supported
     * by the application in descending order of priority. If no match is
     * found, the first locale will be used.
     */
    public array $supportedLocales = ['en'];

    /**
     * ----------
     * Application Timezone
     * ----------
     *
     * The default timezone to use in the application. Note that individual
     * databases chosen in the config/database.php file may have their own
     * timezone settings that can override this one, depending on the
     * database choices you make.
     */
    public string $appTimezone = 'UTC';

    /**
     * ----------
     * Default Character Set
     * ----------
     *
     * This determines which character set is used by default in various methods
     * that require it.
     */
    public string $charset = 'UTF-8';

    /**
     * ----------
     * Database
     * ----------
     *
     * The information about your database connection is contained in the
     * database config file: `app/Config/Database.php`. To show/hide different
     * database connections and/or modify the information is contained within
     * that file.
     *
     * IMPORTANT: You MUST have created the database file or have set the
     * 'tests' => true in tests/bootstrap.php to enable testing against
     * a test database.
     */

    /**
     * ----------
     * Encryption Key
     * ----------
     *
     * If you use the Encryption class, you must set an encryption key.
     * See the user guide for more info.
     *
     * https://codeigniter.com/user_guide/libraries/encryption.html
     *
     * IMPORTANT: Do NOT use this value in production!
     *
     * In production, you would want to change this to an environment variable
     * and never save your key to a repository.
     */
    public string $encryptionKey = '';

    /**
     * ----------
     * Session Variables
     * ----------
     *
     * 'sessionDriver'            = The driver to load: cookie (Classic Session Management
     *                              with cookies, or 'CodeIgniter\Session\Handlers\DatabaseHandler'
     * 'sessionCookieName'        = The name you want the session cookie saved as.
     * 'sessionExpiration'        = The number of SECONDS you want the session to last.
     *                              by default sessions last 7200 seconds (two hours).  Set to zero for no expiration.
     * 'sessionSavePath'          = The location to save sessions: 'php' for PHP default handler
     * 'sessionMatchIP'           = Whether to match the user's IP address when reading the session data
     *                              'false' - the IP is not checked.
     * 'sessionTimeToUpdate'      = how many seconds between CI refreshing Session and cookie data
     * 'sessionRegenerateDestroy' = Whether to destroy session data associated with the old session ID
     *                              when auto-regenerating the session ID. When set to false, the data
     *                              will be later deleted by the garbage collector.
     * 'sessionDBGroup'           = DB Group for sessions database connection
     */
    public string $sessionDriver = 'CodeIgniter\Session\Handlers\FileHandler';
    public string $sessionCookieName = 'ci_session';
    public int $sessionExpiration = 7200;
    public string $sessionSavePath = 'writable/session';
    public bool $sessionMatchIP = false;
    public int $sessionTimeToUpdate = 300;
    public bool $sessionRegenerateDestroy = false;
    public string $sessionDBGroup = 'default';

    /**
     * ----------
     * Cookie Related Variables
     * ----------
     *
     * 'cookiePrefix'   = Set a cookie name prefix if you need to avoid collisions
     * 'cookieDomain'   = Set to .your-domain.com for site-wide cookies
     * 'cookiePath'     = Typically will be a forward slash: /
     * 'cookieSecure'   = Cookie will only be set if a secure HTTPS connection exists.
     * 'cookieHTTPOnly'  = Cookie will only be accessible via HTTP(S) (no javascript)
     * 'cookieSameSite' = Configure cookie SameSite setting. Allowed values are: Strict, Lax, None, ''.
     */
    public string $cookiePrefix = '';
    public string $cookieDomain = '';
    public string $cookiePath = '/';
    public bool $cookieSecure = false;
    public bool $cookieHTTPOnly = true;
    public string $cookieSameSite = 'Lax';

    /**
     * ----------
     * Reverse Proxy IPs
     * ----------
     *
     * If your server is behind a reverse proxy, you must whitelist the proxy
     * IP addresses from which CodeIgniter should trust headers such as
     * X-Forwarded-For or X-Client-IP in order to properly identify
     * the visitor's IP address.
     *
     * You need to set a whitelist of proxy addresses and, optionally, IP addresses
     * or subnets (in CIDR notation) from which to trust proxy headers.
     */
    public array $proxyIPs = [];

    /**
     * ----------
     * CSRF Token Name
     * ----------
     *
     * The token name to be used by the CSRF Protection filter.
     */
    public string $CSRFTokenName = 'csrf_token';

    /**
     * ----------
     * CSRF Header Name
     * ----------
     *
     * The header name to be used by the CSRF Protection filter
     * when checking the token name.
     */
    public string $CSRFHeaderName = 'X-CSRF-TOKEN';

    /**
     * ----------
     * CSRF Cookie Name
     * ----------
     *
     * The cookie name to be used by the CSRF Protection filter.
     */
    public string $CSRFCookieName = 'csrf_cookie';

    /**
     * ----------
     * CSRF Expires
     * ----------
     *
     * The number of seconds this token should be valid for.
     */
    public int $CSRFExpire = 7200;

    /**
     * ----------
     * CSRF Regenerate
     * ----------
     *
     * Regenerate token on every submission?
     */
    public bool $CSRFRegenerate = true;

    /**
     * ----------
     * CSRF Redirect
     * ----------
     *
     * Redirect to previous page with error on failure?
     */
    public bool $CSRFRedirect = true;

    /**
     * ----------
     * CSRF SameSite
     * ----------
     *
     * Setting for CSRF SameSite cookie token. Allowed values are: Strict, Lax, None, ''.
     */
    public string $CSRFSameSite = 'Lax';

    /**
     * ----------
     * Content Security Policy
     * ----------
     *
     * Enables the Response's CSP Emitter, which will called within the response
     * sending process to set the `Content-Security-Policy` header. If false,
     * the CSP Emitter will not be called.
     */
    public bool $CSPEnabled = false;
}
