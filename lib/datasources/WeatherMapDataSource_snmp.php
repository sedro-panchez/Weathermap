<?php
// Pluggable datasource for PHP Weathermap 0.9
// - return a live SNMP value (SNMP v1)

// TARGET snmp:community:host:in_oid:out_oid
// e.g. snmp:public:hostname:1.3.6.1.4.1.3711.1.1:1.3.6.1.4.1.3711.1.2

// The shared logic lives in WeatherMapDataSource_snmpbase (see lib/Weathermap.class.php).
// This class only says which net-snmp function to use for SNMP v1.

class WeatherMapDataSource_snmp extends WeatherMapDataSource_snmpbase {

    protected $snmp_prefix = 'snmp';
    protected $snmp_name = 'SNMP';

    protected function snmpAvailable()
    {
        return function_exists('snmpget');
    }

    protected function snmpFetch($host, $community, $oid, $timeout, $retries)
    {
        return snmpget($host, $community, $oid, $timeout, $retries);
    }
}
