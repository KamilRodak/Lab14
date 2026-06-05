### Serwer phpMyAdmin powinien być dołączony jednocześnie do obu sieci frontend i backend.
---
Aby serwer phpMyAdmin był dostępny na porcie 6001 z poziomu przeglądarki internetowej na hoście, kontener musi znajdować się w sieci zewnętrznej. Dołączenie do sieci frontend oraz zmapowanie portów w pliku Compose umożliwia routing ruchu od użytkownika zewnętrznego do serwera WWW (Apache), na którym działa aplikacja phpMyAdmin.

Zgodnie z zasadami bezpiecznego projektowania architektur wielokontenerowych, kontener bazy danych mysql znajduje się wyłącznie w odizolowanej sieci backend i nie posiada wystawionych portów na świat zewnętrzny, aby aplikacja phpMyAdmin mogła połączyć się z serwerem MySQL, wysłać zapytanie autoryzacyjne i pozwolić na założenie testowej bazy danych, oba te kontenery muszą dzielić wspólną sieć wewnętrzną.

# uruchomienie aplikacji
### komenda
```
docker compose up -d
```
### wynik
```
D:\Pliki\Pliki Studia\Programowanie_aplikacji_w_chmurze_obliczeniowej\Lab14>docker compose up -d
[+] up 6/6
 ✔ Network lab14_backend            Created                                                                                                      0.1s
 ✔ Network lab14_frontend           Created                                                                                                      0.1s
 ✔ Container docker-lemp-mysql      Created                                                                                                      0.2s
 ✔ Container docker-lemp-php        Created                                                                                                      0.2s
 ✔ Container docker-lemp-phpmyadmin Created                                                                                                      0.3s
 ✔ Container docker-lemp-nginx      Created                                                                                                      0.2s

```

# działanie aplikacji

![localhost_4001](zdjecia/4001.png)

```
D:\Pliki\Pliki Studia\Programowanie_aplikacji_w_chmurze_obliczeniowej\Lab14>curl localhost:4001
<h1>Wielokontenerowy Stack LEMP dziala poprawnie!</h1><p>Wersja PHP: 8.3.31</p><p style='color:green; font-weight:bold;'>Sukces: Pobrano poswiadczenia z Docker Secrets i polaczono z baza danych MySQL przez siec backend!</p>
```

![localhost_6001](zdjecia/6001.png)

### komendy
```
docker compose ls
docker compose ps
```
### wynik działania
```
D:\Pliki\Pliki Studia\Programowanie_aplikacji_w_chmurze_obliczeniowej\Lab14>docker compose ls
NAME                STATUS              CONFIG FILES
lab14               running(4)          D:\Pliki\Pliki Studia\Programowanie_aplikacji_w_chmurze_obliczeniowej\Lab14\docker-compose.yml,D:\Pliki\Pliki Studia\Programowanie_aplikacji_w_chmurze_obliczeniowej\Lab14\docker-compose.override.yml

D:\Pliki\Pliki Studia\Programowanie_aplikacji_w_chmurze_obliczeniowej\Lab14>docker compose ps
NAME                     IMAGE                   COMMAND                  SERVICE      CREATED          STATUS          PORTS
docker-lemp-mysql        mysql:8.4               "docker-entrypoint.s…"   mysql        38 minutes ago   Up 38 minutes   3306/tcp, 33060/tcp
docker-lemp-nginx        nginx:1.25-alpine       "/docker-entrypoint.…"   nginx        38 minutes ago   Up 38 minutes   0.0.0.0:4001->80/tcp, [::]:4001->80/tcp
docker-lemp-php          lab14-php               "docker-php-entrypoi…"   php          38 minutes ago   Up 38 minutes   9000/tcp
docker-lemp-phpmyadmin   phpmyadmin:5.2-apache   "/docker-entrypoint.…"   phpmyadmin   38 minutes ago   Up 38 minutes   0.0.0.0:6001->80/tcp, [::]:6001->80/tcp
```