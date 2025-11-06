<?php
/**
 * @package EvolutionScript
 * @author: EvolutionScript S.A.C.
 * @Copyright (c) 2010 - 2020, EvolutionScript.com
 * @link http://www.evolutionscript.com
 */

namespace Config;


use CodeIgniter\Config\BaseConfig;

class Helpdesk extends BaseConfig
{
    #Database host
    const DB_HOST = 'localhost';
    // const DB_HOST = '203.123.60.14';

    #Database username
    // const DB_USER = 'root';
    const DB_USER = 'bps1473_ppd';

    #Database password
    // const DB_PASSWORD = '';
    const DB_PASSWORD = 'adw{}5;9NWzB';

    #Database name
    const DB_NAME = 'bps1473_ppd-online';
    // const DB_NAME = 'ppd-online';

    #Database table prefix
    const DB_PREFIX = 'ppd_';

    #Database port, do not change it if you are not sure
    const DB_PORT = 3306;

    #URL of your helpdesk
    // const SITE_URL = 'https://webapps.bps.go.id/dumaikota/ppd-online/';
    const SITE_URL = 'https://dumaikota.web.bps.go.id/ppd-online/';
    // const SITE_URL = 'http://localhost/ppd-online-main';

    #Upload path for images used in HTML editor and logo
    const UPLOAD_PATH = FCPATH.'upload';

    #Default helpdesk language
    const DEFAULT_LANG = 'id';

    #URI name to access to staff panel. Ex: staff / then you can access in localhost/ppd-online/{locale}/staff
    const STAFF_URI = 'staff';
}