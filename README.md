# PHP CORS Proxy 
En enkel PHP-proxy för att kringgå CORS-begränsningar vid anrop till externa API:er.
 
## Vad är det? 
När en webbläsare gör en förfrågan till en annan domän blockeras den ofta av webbläsarens CORS-policy (Cross-Origin Resource Sharing). Genom att använda den här proxyn skickas förfrågan istället via din egen server, vilket kringgår problemet eftersom CORS bara gäller i webbläsaren.
 
## Krav 
- PHP 7.4 eller senare
- cURL-tillägget aktiverat (`php-curl`)
 
## Installation 
1. Ladda ner `index.php` och lägg den i din webbservers publika mapp.
2. Öppna filen och uppdatera `$allowedDomains` med de domäner du vill tillåta. (Bortkommenterat nu)
 
## Användning 
Anropa proxyn från din frontend genom att skicka den externa URL:en som en query-parameter:
 
```javascript
const externalUrl = 'https://api.example.com/data';
const response = await fetch('https://sökvägtilldinwebbserver/index.php?url=' + encodeURIComponent(externalUrl));
const data = await response.json();
```
 
## Konfiguration 
I `index.php` finns en vitlista över tillåtna domäner:
 
```php
$allowedDomains = ['api.example.com', 'another-api.com'];
```
 
Lägg till de domäner du behöver anropa. Förfrågningar till domäner som inte finns i listan avvisas med HTTP 403. (Bortkommenterat nu - så det fungerar för allt - inte optimalt)
 
## Säkerhet
Ehum...


## Av 
Mattias Dahlgren, mattias.dahlgren@miun.se