# Belco Hyvä compatibility module

Hyvä compatibility module for [Belco_Widget](https://github.com/forwarder/belco-magento2) Customer Service .

## Installation

best way is to install through composer.
```
composer require falconmedia/magento2-belco-hyva
php bin/magento module:enable Belco_Widget Belco_Hyva
php bin/magento setup:upgrade
```


## Security

- The widget config (customer data) is loaded via an uncached POST endpoint protected by the form key. It is never rendered into full-page cached HTML.
- The API secret never leaves the server; only an HMAC of the customer id is sent to the browser.
- The widget is only rendered when a Shop id is configured.

For support about Belco, please contact Belco 

Contributors
- @henkvalk
- @allrude
- @etalesramon 
