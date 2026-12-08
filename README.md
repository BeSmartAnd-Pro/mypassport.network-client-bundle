# mypassport dla Symfony

## Instalacja

Wymaga PHP 8.4 lub nowszego oraz Symfony 7.4 lub 8.x.

```sh
composer require besmartand-pro/mypassport.network-client-bundle
```

## Konfiguracja

Dodaj `BeSmartAndPro\MyPassport\Symfony\MyPassportClientBundle` do `config/bundles.php` z opcją `['all' => true]`. Ustaw zmienne środowiskowe używane w konfiguracji poniżej.

```yaml
# config/packages/my_passport_client.yaml
my_passport_client:
    issuer: '%env(MYPASSPORT_ISSUER)%'
    client_id: '%env(MYPASSPORT_CLIENT_ID)%'
    client_secret: '%env(MYPASSPORT_CLIENT_SECRET)%'
    redirect_uri: '%env(MYPASSPORT_REDIRECT_URI)%'
```

## Logowanie

Wstrzyknij `BeSmartAndPro\MyPassport\MyPassportClient` do kontrolera logowania.

```php
$authorization = $passport->begin(['given_name', 'addresses:read', 'offline_access']);
$request->getSession()->set('passport_authorization', $authorization);
return new RedirectResponse($authorization->getUrl());
```

W callbacku **usuń** stan z sesji przed jego wykorzystaniem (także przy błędzie lub anulowaniu):

```php
$authorization = $request->getSession()->remove('passport_authorization');
// Gdy brak AuthorizationSession albo odpowiedź zawiera error, zakończ logowanie.
$result = $passport->complete($authorization, $request->query->getString('code'), $request->query->getString('state'));
// Powiąż konto przez ($result->getIssuer(), $result->getSubject()).
$profile = $passport->profile($result->getToken()->getToken());
```

Sekret i tokeny przechowuj w chronionej pamięci serwera. Refresh token wymaga atomowej rotacji i blokady przed równoległym odświeżaniem. Nie traktuj niezweryfikowanego e-maila jako klucza konta.

## Przycisk logowania

Uruchom `php bin/console assets:install public`, dołącz `bundles/mypassportclient/sign-in.css` i wstaw szablon:

```twig
{% include '@MyPassportClient/sign_in.html.twig' with {
    login_url: path('app_mypassport_login'),
    dark: false,
    full_width: false,
    icon_only: true
} %}
```

`app_mypassport_login` to nazwa Twojej trasy rozpoczynającej logowanie.

## Język przycisku

Etykiety przycisku są dostępne w 41 językach. Szablon `sign_in.html.twig` używa bieżącego języka translatora Symfony; można podać własny `label`. Regionalne kody są normalizowane; nieznany kod etykiety używa angielskiego.

## GraphQL

Przekaż token dostępu, zapytanie i zmienne do `graphql()`. Dostęp do danych zależy od zgody użytkownika. Schemat SDL jest dostępny pod `/developers/schema`.

## Edytor adresu

`addresses:write` pozwala otworzyć edytor mypassport przez `POST /api/widget-sessions`. Nie umożliwia bezpośredniego zapisu adresu przez REST ani GraphQL. Użytkownik zapisuje zmiany w oknie mypassport; odczyt wyniku wymaga osobnego `addresses:read`.
