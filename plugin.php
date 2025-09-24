<?php
/*
Plugin Name: yourls-log-host
Plugin URI: https://github.com/vijfhoek/yourls-log-host
Description: Logs the Host header to the database
Version: 0.1
Author: Sijmen Schoon (vijfhoek)
Author URI: https://github.com/vijfhoek
*/

function log_hosts_get_host() {
	if (!isset($_SERVER['HTTP_HOST'])) {
		return null;
	}

	return strip_tags(html_entity_decode($_SERVER['HTTP_HOST']));
}

yourls_add_filter('shunt_log_redirect', 'log_hosts_shunt_log_redirect');
function log_hosts_shunt_log_redirect($_, $keyword) {
	if (!yourls_do_log_redirect()) {
        return true;
    }

	$table = YOURLS_DB_TABLE_LOG;
    $ip = yourls_get_IP();
    $binds = [
        'now'      => date( 'Y-m-d H:i:s' ),
        'keyword'  => yourls_sanitize_keyword($keyword),
        'referrer' => substr(yourls_get_referrer(), 0, 200),
        'ua'       => substr(yourls_get_user_agent(), 0, 255),
        'ip'       => $ip,
        'location' => yourls_geo_ip_to_countrycode($ip),
		'host'     => substr(log_hosts_get_host(), 0, 200),
    ];

    // Try adding to the database. If something goes wrong, return `false` to
	// fall back to the original behaviour.
	try {
        $result = yourls_get_db()->fetchAffected(
			<<<EOF
				INSERT INTO `$table` (click_time, shorturl, referrer, user_agent, ip_address, country_code, host)
				VALUES (:now, :keyword, :referrer, :ua, :ip, :location, :host)
			EOF,
			$binds
		);
	} catch (Exception $e) {
		$result = false;
	}

    return $result;
}

