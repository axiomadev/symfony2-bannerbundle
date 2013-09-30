<?php

namespace Axioma\BannerBundle\Services;

use Doctrine\ORM\EntityManager;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Class Banner
 * @package Axioma\BannerBundle\Services
 */
class Banner
{
    /**
     * @var \Doctrine\ORM\EntityManager
     */
    protected $em;

    /**
     * @var \Symfony\Component\DependencyInjection\ContainerInterface
     */
    protected $container;

    /**
     * @var
     */
    protected $options;

    /**
     * @param EntityManager $em
     * @param ContainerInterface $container
     * @param $options
     */
    public function __construct(EntityManager $em, ContainerInterface $container, $options)
    {
        $this->em = $em;
        $this->container = $container;
        $this->options = $options;
    }

    /**
     * Render need banner(s)
     *
     * @param $spot
     * @return string
     */
    public function getBanner($spot)
    {
        $params = $this->options['spots'][$spot]['params'];
        $repository = $this->em->getRepository($this->options['banner_class']);

        $orderDirection = empty($params['order_direction']) ? 'ASC' : $params['order_direction'];
        $limit = empty($params['max_count']) ? null : $params['max_count'];

        if ($params['order_by'] == 'random') {
            $banners = $repository->findBy(array(
                    'spot' => $spot,
                    'isActive' => true
                ));

            shuffle($banners);
            $banners = array_slice($banners, 0, $limit);
        } else {
            $orderBy = array($params['order_by'] => $orderDirection);
            $banners = $repository->findBy(array(
                    'spot' => $spot,
                    'isActive' => true
                ), $orderBy, $limit);
        }

        return $this->container->get('templating')->render($this->options['spots'][$spot]['template'],
                array(
                    'banners' => $banners,
                    'params' => $params
                ));
    }

    /**
     * Return banner link
     *
     * @param $id
     *
     * @return mixed
     */
    public function getLink($id)
    {
        $repository = $this->em->getRepository($this->getBannerClass());
        $banner = $repository->find($id);

        if (is_null($banner)) {
            return null;
        }

        return $banner->getLink();
    }

    /**
     * Return Banner class
     *
     * @return mixed
     */
    public function getBannerClass()
    {
        return $this->options['banner_class'];
    }
}