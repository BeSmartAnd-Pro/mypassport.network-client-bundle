<?php

declare(strict_types=1);

namespace BeSmartAndPro\MyPassport\Symfony\Tests;

use BeSmartAndPro\MyPassport\Symfony\DependencyInjection\MyPassportClientExtension;
use BeSmartAndPro\MyPassport\MyPassportClient;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Twig\Environment;
use Symfony\Bridge\Twig\Extension\TranslationExtension;
use Symfony\Component\Translation\Translator;
use Symfony\Component\Translation\Loader\JsonFileLoader;
use Twig\Loader\FilesystemLoader;
use Twig\TwigFunction;

final class BundleTest extends TestCase
{
    public function testTwigSupportsLogoOnlyAndEscapesTheLoginUrl(): void
    {
        $twig = new Environment(new FilesystemLoader(dirname(__DIR__) . '/templates'), ['autoescape' => 'html']);
        $twig->addExtension(new TranslationExtension(new Translator('pl')));
        $twig->addFunction(new TwigFunction('asset', static fn (string $path): string => '/' . $path));
        $html = $twig->render('sign_in.html.twig', ['login_url' => '/login?x=" onclick="bad', 'icon_only' => true]);
        self::assertStringContainsString('mypassport-signin--icon', $html);
        self::assertStringContainsString('aria-label="Zaloguj się przez mypassport.network"', $html);
        self::assertStringNotContainsString('<span>', $html);
        self::assertStringContainsString('&quot;', $html);
    }

    public function testTwigUsesTheTranslatorLanguageAndEscapesCustomLabels(): void
    {
        $translator = new Translator('en');
        $translator->addLoader('json', new JsonFileLoader());
        $translator->addResource('json', dirname(__DIR__) . '/Resources/translations/messages.en.json', 'en');
        $twig = new Environment(new FilesystemLoader(dirname(__DIR__) . '/templates'), ['autoescape' => 'html']);
        $twig->addExtension(new TranslationExtension($translator));
        $twig->addFunction(new TwigFunction('asset', static fn (string $path): string => '/' . $path));
        $html = $twig->render('sign_in.html.twig', ['login_url' => '/login', 'icon_only' => true]);
        self::assertStringContainsString('aria-label="Log in with mypassport.network"', $html);
        $custom = $twig->render('sign_in.html.twig', ['login_url' => '/login', 'label' => '<script>unsafe</script>']);
        self::assertStringNotContainsString('<script>', $custom);
    }

    public function testSymfonyConfigurationBuildsAnInjectableClient(): void
    {
        $container = new ContainerBuilder();
        new MyPassportClientExtension()->load([[
            'issuer' => 'https://passport.example', 'client_id' => 'client',
            'client_secret' => 'secret', 'redirect_uri' => 'https://shop.example/callback',
        ]], $container);
        $container->getDefinition(MyPassportClient::class)->setPublic(true);
        $container->compile();
        $client = $container->get(MyPassportClient::class);
        self::assertInstanceOf(MyPassportClient::class, $client);
        self::assertStringStartsWith('https://passport.example/mobile/authorize?', $client->begin()->getUrl());
    }
}
