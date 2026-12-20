# Weathermap (unofficial fork)

This is an unofficial fork of [librenms-plugins/Weathermap](https://github.com/librenms-plugins/Weathermap), the Network Weathermap plugin for LibreNMS. It is not part of the LibreNMS project, and LibreNMS does not support it. Its aim is to keep the plugin working with current LibreNMS.

To install it, follow [INSTALL.md](INSTALL.md). To switch an install of the official plugin to this fork:

    cd /opt/librenms/html/plugins/Weathermap
    git checkout map-poller.php    # only if you edited it to get the maps updating again
    git remote set-url origin https://github.com/sedro-panchez/Weathermap.git
    git pull

Report problems in this repository's issues, not to LibreNMS.

## Changes from the official plugin

### 0.98b-13

- Documentation: `INSTALL.md` no longer mentions PEAR or the 0.98a migration. It explains cloning as the `librenms` user, the `chown` and `git safe.directory` problem, the poller test, and the LibreNMS `/install` redirect.
- The CLI check (`check.php`) no longer warns about the PEAR `Console_Getopt` module, which the CLI does not need.
- PHP 8.5 deprecations removed: optional parameters before a required one in `HTML_ImageMap`, and a `file_exists(null)` call in the RRD data source. Rendered maps are unchanged.
- The data picker accepts IPv6 host names: colons in the name are replaced by underscores in the RRD path, as LibreNMS stores them (PR #80 by Clément Primot).

### 0.98b-12

- The `snmp`, `snmp2c` and `snmp3` data sources accept IPv6 addresses. Write the address in square brackets, for example `TARGET snmp2c:public:[2001:db8::1]:1.3.6.1.2.1.2.2.1.10.1:1.3.6.1.2.1.2.2.1.16.1`. An IPv4 address or a host name works as before. An IPv6 address without brackets is not recognised, because its colons cannot be told apart from the separators.
- No more PHP warning on the first failed poll of an SNMP host (the failure counter starts at 0).
- The data picker builds correct graph and device links: the base URL comes from `APP_URL` (based on PR #104).
- New section in this README: how to colour nodes by ping status from `icmp-perf.rrd`, which needs no new code.


### 0.98b-11

- Removed the `imagedestroy()` calls (a no-op since PHP 8.0, deprecated in PHP 8.5) that printed a deprecation notice on every poll.
- The plugin now reports its version as `0.98b-11`.
- A target that no data source can read (for example rrd when its extension is missing) no longer crashes the whole render: it counts as 0. Non-numeric values from a data source are treated as no data.
- Explicit `(int)` casts on the coordinates and sizes passed to GD, which removes the PHP 8.1+ "implicit conversion from float" deprecations. The values are truncated exactly as before, so the images do not change.

### 0.98b-10

- The `snmp` and `snmp2c` data sources, which were duplicated line for line, now share a single implementation (`WeatherMapDataSource_snmpbase`); each subclass only declares its TARGET prefix and net-snmp function. No behaviour change. (`snmp3` keeps its own implementation for v3 credentials.)

### 0.98b-9

- Editor usability: Escape now also cancels while you are adding a link, the via-point prompt typo is fixed, the duplicated `images_help` element ids are made unique (which also makes the editor-settings help text appear), `node1` no longer leaks as a global, and `help_handler` no longer relies on an `"undefined"` string sentinel or a leftover debug `alert()`.

### 0.98b-8

- The map timestamp no longer uses `strftime()`, which is deprecated since PHP 8.1 and removed in PHP 9. A small helper translates the `%`-codes in the timestamp config strings to `date()`, so existing config keeps working.

### 0.98b-7

- The renderer (`weathermap.php`) no longer needs PEAR. It required `Console/Getopt.php`, which is not installed on current PHP, so on a fresh system no map was drawn. It now parses the command line with PHP's own `getopt()`.

### 0.98b-6

Cleanup, no change in behaviour:

- Removed the unused `newedit.js`, `newedit08.js` and `editor.css` (an old editor nothing loads).
- Removed dead functions from `editor.js` (`default_toolbar`, `working_toolbar`, `coord_capture`, `cleanupJS`).
- Removed the Cacti-only data sources (`cactihost`, `cactithold`, `dsstats`), `ds-common.php`, and the Cacti helper scripts in `random-bits`. These never ran under LibreNMS.
- Removed a dead PHP4-style constructor in the map class.

### 0.98b-5

- Labels with accents now draw correctly with the built-in GD fonts (for example "Ocupación"). They are converted from UTF-8 to Latin-1 before drawing; TrueType fonts already worked and are unchanged.

### 0.98b-4

Bugs found reviewing the code:

- Editor: the Align Vertical and Horizontal buttons did not work (an undefined constant, a fatal error on PHP 8).
- The 11 `assert()` checks were strings, which PHP 8 no longer evaluates, so none of them checked anything.
- Number formatting with `%k` lost the text next to the token: `%.2kbps` printed `1.5M` instead of `1.5Mbps`.
- The `wmdata` data source never returned data.
- `rrd_use_poller_output 1` called a method that does not exist (a fatal error). That Cacti option is now ignored and the data is read with rrdtool.
- SNMPv3 ignored `snmp_timeout`, `snmp_retries` and `snmp_abort_count`.
- PHP 8.2 deprecations: `${var}` string interpolation, and two undeclared properties.

### 0.98b-3

- Editor: pressing Escape cancels a click-to-place in progress (adding or moving a node, adding a via, or placing the timestamp or a legend), instead of leaving the map waiting for a click with no way out.

### 0.98b-2

- map-poller.php only processes files with a `.conf` extension in configs/, from [librenms-plugins/Weathermap#93](https://github.com/librenms-plugins/Weathermap/pull/93) by Martín Gómez.
- WeatherMapDataSource_rrd strips only a leading `./` from the RRD path when rrdcached is used. The official plugin fixed one of the two places this happens; this fixes the other. Same bug as [#88](https://github.com/librenms-plugins/Weathermap/issues/88) and [#91](https://github.com/librenms-plugins/Weathermap/pull/91) by Eric Lindsjö.

### 0.98b-1

- map-poller.php loads the LibreNMS config with `lnms config:get --dump`. LibreNMS removed `config_to_json.php` in [librenms/librenms#21376](https://github.com/librenms/librenms/pull/21376), and without it the maps stopped updating. Also proposed to the official plugin in [librenms-plugins/Weathermap#107](https://github.com/librenms-plugins/Weathermap/pull/107).

----

## Coloring nodes by ping status

A node can show whether its device answers pings, using the `icmp-perf.rrd` file that LibreNMS writes for every device on each poll. The `rcv` value is the number of replies out of the three sent per poll (0 to 3), so one scale can turn it into a colour:

```
SCALE estado 0    0.99  220  38  38    # red: no reply
SCALE estado 0.99 2.99  255 165   0    # orange: some replies lost
SCALE estado 2.99 3      40 175  75    # green: all replies received

NODE Central
	TARGET gauge:./172.16.0.200/icmp-perf.rrd:rcv:-
	USEICONSCALE estado in absolute
	ICON 26 26 round
	POSITION 500 299
```

- `gauge:` makes the value be read as it is, not as a rate.
- `USEICONSCALE estado in absolute` takes the colour from the `estado` scale, using the value of `in`. The `:-` at the end means there is no out value.
- The path is the one LibreNMS uses for the device, relative to its RRD folder. Check it against the device's graphs before relying on it.

This shows ping reachability, not LibreNMS's alert state: a device can lose some pings without being marked down, and LibreNMS can mark a device down when the ping data looks fine. If you need LibreNMS's own state, it has to be read from its database, which this plugin does not do.

## About the plugin

This is a modification of the PHP Network Weathermap plugin for libreNMS, the migrations corresponds to version 0.98a of the original Network Weathermap, see: https://github.com/howardjones/network-weathermap/tree/0.98-php7

----

This is  modified version of PHP Network Weathermap (original README is below)

The modified version starts at version 0.1 by Neil Lathwood (neil@lathwood.co.uk) for use as a plugin for LibreNMS and currently includes basic support for picking out nodes and links from your LibreNMS install. See INSTALL for details.

This is PHP Network Weathermap, version 0.97b by Howard Jones (howie@thingy.com)

See the docs sub-directory for full HTML documentation, FAQ and example config.

See CHANGES for the most recent updates, listed by version.

See COPYING for the license under which php-weathermap is released.

There is much more information, tutorials and updates available at:
http://www.network-weathermap.com/


----

PHP Weathermap contains components from other software developers:

overlib.js is part of Overlib 4.21, copyright Erik Bosrup 1998-2004. All rights reserved.
See http://www.bosrup.com/web/overlib/?License

The Bitstream Vera Open Source fonts (Vera*.ttf) are copyright Bitstream, Inc.
See http://www.bitstream.com/font_rendering/products/dev_fonts/vera.html

The manual uses the Kube CSS Framework - http://imperavi.com/kube/
and ParaType's PT Sans font: http://www.fontsquirrel.com/fonts/PT-Sans

jquery-latest.min.js is the jQuery javascript library - written by John Resig and collaborators.
http://docs.jquery.com/Licensing

Some of the icons used in the editor, and also supplied in the images/ folder are
from the excellent Fam Fam Fam Silk icon collection by Mark James:
http://www.famfamfam.com/lab/icons/silk/
These are released under the Creative Commons Attribution 2.5 License
http://creativecommons.org/licenses/by/2.5/

----

Thanks to Edgeuno for the support, visit us at https://edgeuno.com/
