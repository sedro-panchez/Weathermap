### Notice
This is an unofficial fork of the Network Weathermap plugin for LibreNMS. The changelog is in README.md.
The official plugin is https://github.com/librenms-plugins/Weathermap

----
### Prerequisites

* A working LibreNMS installation (it must be able to run its own poller and web UI).
* PHP with the GD extension (LibreNMS already requires it).
* `rrdtool` if your maps read RRD files (`TARGET rrd:...`).

No PEAR packages are needed.

### Installing Network-WeatherMap

### Step 1.
Install the plugin in the LibreNMS plugins directory, `/opt/librenms/html/plugins/Weathermap/`.
Run the clone as the `librenms` user, so the files are owned by it from the start and steps 2 and 3 are simpler:

    cd /opt/librenms/html/plugins
    sudo -u librenms git clone https://github.com/sedro-panchez/Weathermap.git Weathermap

If you clone as root instead, `git` will refuse to work in the directory afterwards ("dubious ownership") unless you
mark it safe with `git config --global --add safe.directory /opt/librenms/html/plugins/Weathermap`, and you must run step 2.

### Step 2.
Only needed if you cloned as root. Give the plugin to the `librenms` user and make the configs directory writable:

    chown -R librenms:librenms /opt/librenms/html/plugins/Weathermap/
    chmod 775 /opt/librenms/html/plugins/Weathermap/configs

The web editor writes map files into `configs/`, and the poller runs as `librenms`. On a standard LibreNMS install the web
server also runs as `librenms`. If your web server runs as another user (for example `www-data`), add that user to the
`librenms` group and keep `configs/` group-writable.

On SELinux systems also run: `chcon -R -t httpd_cache_t /opt/librenms/html/plugins/Weathermap/`

### Step 3.
Enable the poller by adding this line to the LibreNMS cron file (`/etc/cron.d/librenms`):

    */5 * * * * librenms /opt/librenms/html/plugins/Weathermap/map-poller.php >> /dev/null 2>&1

Check it works before waiting for cron:

    sudo -u librenms php /opt/librenms/html/plugins/Weathermap/map-poller.php; echo "exit=$?"

It should exit with `exit=0` and print no errors.

### Step 4.
Enable the plugin in the LibreNMS web UI: Plugins -> Plugin Admin (on LibreNMS 26.x this is `/plugin/settings`).
Weathermap is listed there as inactive until you enable it.

If LibreNMS redirects you to `/install`, finish its web installer first. If you installed LibreNMS from the command line
and the web installer was skipped, set `INSTALL=false` in LibreNMS `.env`. This is a LibreNMS setting, not a Weathermap one.

### Step 5.
You should now see Weathermap under Overview -> Plugins -> Weathermap.
Create your maps. When you create a map:
* In Map Style, select Overlib for HTML Style, and submit.
* In Map Properties, set an output image filename and an output HTML filename. Use the `output/` folder, which git ignores,
  for example `output/mymap.png` and `output/mymap.html`.

### Optional
If your LibreNMS is not installed in the standard directory, set `$basehref` in `config.inc.php` of the plugin.
