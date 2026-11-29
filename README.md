# SolidPing PHP SDK

Official PHP SDK for [SolidPing](https://www.solidping.io): manage checks, incidents and status
pages from PHP without writing HTTP calls.

Work in progress, not published yet. The target is described in
[fclairamb/solidping#1117](https://github.com/fclairamb/solidping/issues/1117).

```bash
composer require solidping/solidping
```

```php
$sp = new \SolidPing\Client(); // reads SOLIDPING_URL, SOLIDPING_ORG, SOLIDPING_TOKEN

$check = $sp->checks->create(['name' => 'Website', 'config' => ['url' => 'https://acme.com']]);
echo $check->slug, ' ', $check->status, "\n";
```

## License

MIT
