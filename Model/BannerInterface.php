<?php

namespace Axioma\BannerBundle\Model;

/**
 * Class BannerInterface
 * @package Axioma\BannerBundle\Model
 */
interface BannerInterface
{
    /**
     * @return mixed
     */
    public function getId();

    /**
     * @return mixed
     */
    public function getTitle();

    /**
     * @return mixed
     */
    public function getSpot();

    /**
     * @return mixed
     */
    public function getBanner();

    /**
     * @return mixed
     */
    public function getLink();

    /**
     * @return mixed
     */
    public function getIsActive();

    /**
     * @param $clickCount
     *
     * @return mixed
     */
    public function setClickCount($clickCount);

    /**
     * @return mixed
     */
    public function getClickCount();
}