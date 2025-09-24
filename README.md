# yourls-log-host

**Plugin URI:** [https://github.com/vijfhoek/yourls-log-host](https://github.com/vijfhoek/yourls-log-host)\
**Author:** Sijmen Schoon (vijfhoek)\
**Version:** 0.1

## Description
This plugin for [YOURLS](https://yourls.org/) logs the `Host` header of incoming requests to your database whenever a short URL is accessed. This is useful for tracking which hostnames are making requests to your YOURLS instance.

## Installation
1. Download or clone this repository into the `/user/plugins/` directory of your YOURLS installation:

   ```bash
   git clone https://github.com/vijfhoek/yourls-log-host.git
   ```

2. Add a `host` column to your YOURLS log table (`yourls_log`) in your database:

   ```sql
   ALTER TABLE `yourls_log` ADD `host` VARCHAR(100) NULL;
   ```

3. Go to the plugins administration page and activate the plugin.

## Usage
Once activated, every time a short URL is visited, the plugin will log the `Host` header value into the `yourls_log` database table.

You can view this data by querying the database directly.

## License
MIT License. See [LICENSE](LICENSE) for details.
