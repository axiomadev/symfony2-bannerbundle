Axioma Banner Bundle
======================

Add banner system 

Features
-------------

- Adds fully functional section to the SonataAdmin
- Full control of banners on frontend

Preview
-------------
![Banner Bundle](http://cl.ly/image/3v3W36333N3c/Screenshot%202014-05-20%2010.27.04.png)

Installation
-------------

1. Add bundle into composer.json
2. And add axioma repository for all our bundles
3. Download BannerBundle via composer
4. Enable the Bundle
5. Install assets
6. Add routes for bundle
7. Configure banner section in config.yml
8. (Optionally) Create your own Banner entity
9. (Optionally) Change group for sonata dashboard
10. (Optionally) Change label for sonata dashboard
11. Render banners
12. Custom template example for banner

***

#### 1. Add line to the block "require":

```yaml
"axioma/banner-bundle": "dev-master"
```

#### 2. Add "repositories" block if not exists or add line to existing:

```yaml
{
    "repositories": [
        {
            "type": "composer",
            "url": "http://packages.axioma.lv"
        }
    ]
}
```

#### 3. Run composer

```bash
composer update axioma/banner-bundle
```

#### 4. Enable bundles in AppKernel.php

```php
new Axioma\BannerBundle\BannerBundle(),
```

#### 5. Install new assets

```bash
php app/console assets:publish web --symlink
```

#### 6. Add routes
:bangbang: *IMPORTANT:* Route should be added BEFORE sonata admin routes (in the beginning of the file)

```yaml
banners:
    resource: "@BannerBundle/Resources/config/routing.yml"
    prefix:   /
```

#### 7. Configure banner section in config.yml
You can see all available configuration below. For each spot you can define your own template.

```yaml
banner:
    banner_class: BannerBundle:Banner
    spots:
        header:
            name: Header
            template: 'BannerBundle:Banner:show.html.twig'
            params:
                max_count: 1
                max_width: 600
                max_height: 200
                order_by: id
                order_deriction: asc
        footer:
            name: Footer
            template: 'BannerBundle:Banner:show.html.twig'
            params:
                max_count: 1
                max_width: 600
                max_height: 200
                order_by: random  # view random banner(s)
                order_deriction: asc
```

#### 8. (Optionally) Create your own Banner entity
:bangbang: *IMPORTANT:* Your entity should implement BannerInterface and change banner_class parameter in config

```php
class Banner extends AttachModel implements BannerInterface
{
}
```
```yaml
banner:
    banner_class: CustomBundle:Banner
```

#### 9. (Optionally) Add parameter to your services.yml

```yaml
axioma.banner.admin.group: 'Контент'
```

#### 10. (Optionally) Add parameter to your services.yml

```yaml
axioma.banner.admin.label: 'Баннеры'
```

#### 11. Render banner

```twig
{{ render_banner('spot') }}
```

#### 12. Custom template example for banner 

```twig
{% spaceless %}
    {% for banner in banners %}
        <a href="{{ path('banner_go', {'id': banner.id}) }}" class="banner">
            &lt;img width="{{ params.max_width }}" height="{{ params.max_height }}" src="{{ banner.banner }}" alt="{{ banner.title }}"&gt;
        </a>
    {% endfor %}
{% endspaceless %}

```