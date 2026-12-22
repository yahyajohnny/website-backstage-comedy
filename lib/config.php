<?php
declare(strict_types=1);

const BCN_SITE_URL = 'https://www.backstage-comedy.de';
const BCN_SITE_NAME = 'Backstage Comedy Night München';
const BCN_ORG_NAME = 'Backstage Comedy Night';
const BCN_EMAIL = 'haha@backstage-comedy.de';
const BCN_INSTAGRAM = 'https://www.instagram.com/backstage.comedy.night/';
const BCN_TIMEZONE = 'Europe/Berlin';
const BCN_ADS_ID = 'AW-18538304027';
const BCN_ASSET_VERSION = '20261222seo';

function bcn_data_path(): string
{
    return dirname(__DIR__) . '/data/events.json';
}
