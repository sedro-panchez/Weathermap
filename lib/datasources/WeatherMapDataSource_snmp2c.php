<?php
// Pluggable datasource for PHP Weathermap 0.9
// - return a live SNMP value (SNMP v2c)

// TARGET snmp2c:community:host:in_oid:out_oid
// e.g. snmp2c:public:hostname:1.3.6.1.4.1.3711.1.1:1.3.6.1.4.1.3711.1.2

// The shared logic lives in WeatherMapDataSource_snmpbase (see lib/Weathermap.class.php).
// This class only says which net-snmp function to use for SNMP v2c.

class WeatherMapDataSource_snmp2c extends WeatherMapDataSource_snmpbase {

    protected $snmp_prefix = 'snmp2c';
    protected $snmp_name = 'SNMP2c';

    protected function snmpAvailable()
    {
        return function_exists('snmp2_get');
    }

    protected function snmpFetch($host, $community, $oid, $timeout, $retries)
    {
        return snmp2_get($host, $community, $oid, $timeout, $retries);
    }
}
