Axioma Banner Bundle
======================

Banner system integration

Features
-------------

    - Adds fully functional section to the SonataAdmin
    - Banner rendering

Installation
-------------
    1. Download TranslationBundle via composer
    2. Enable the Bundle
    3. Install assets
    4. Import routes
    5. Create Banner Entity
    6. Define admin service
    7. Render banner


    - Add line to the block "require":
        "axioma/banner-bundle": "dev-master"

    - Add block "repositories" if not exists or add line to existing:
        "repositories":{
            "axioma/banner-bundle":{ "type":"git", "url":"git@lab.axioma.lv:symfony2/bannerbundle.git" }
        },

    - Run composer install

    - Enable bundle in AppKernel.php:
        "new Axioma\BannerBundle\BannerBundle(),"

    - Install new assets:
        php app/console assets:publish web --symlink

    - Add route
        axioma_banners:
            resource: "@BannerBundle/Resources/config/routing.yml"
            prefix:   /

    - Create your own Banner entity and implement BannerInterface
    
    - Define admin service for banners
    
    - Render banner with render_banner('spot')

Configuration example
============


You can configure default query parameter names and templates


**Default**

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

**Minimal**

```yaml
banner:
    spots:
        right:
            name: Right
            params: ~