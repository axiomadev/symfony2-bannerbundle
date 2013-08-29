<?php

namespace Axioma\BannerBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;
use FindCapacity\Entity\Banner;


class BannerAdmin extends Admin
{
    protected $baseRouteName = 'banners';
    protected $baseRoutePattern = 'banners';
    protected $classnameLabel = 'banners';

    public function getIcon()
    {
        return 'bundles/banner/icons/banners.png';
    }

    /**
     * {@inheritDoc}
     */
    public function getBatchActions()
    {
        return array();
    }

    /**
     * {@inheritDoc}
     */
    protected function configureDatagridFilters(DatagridMapper $mapper)
    {
        $mapper
            ->add('spot', 'doctrine_orm_choice', array(
                'label' => 'Spot',
                'field_type' => 'choice',
                'field_options' => array(
                    'choices' => $this->getAllowedSpots()
                )
            ))

            ->add('title', null, array(
                'label' => 'Title'
            ))
        ;
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('title', null, array(
                'label' => 'Title',
                'sortable' => false
            ))
            ->add('banner', null, array(
                'label' => 'Banner',
                'template' => 'BannerBundle:Banner:admin_show.html.twig',
                'sortable' => false
            ))
            ->add('spot', null, array(
                'label' => 'Spot',
                'sortable' => false
            ))
            ->add('enabled', null, array(
                'label' => 'Is enabled',
                'sortable' => false,
                'editable' => true
            ))
            ->add('_action', '_action', array(
                'label' => 'Actions',
                'actions' => array(
                    'edit' => array(),
                    'delete' => array()
                )
            ))
        ;
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper
            ->add('title', null, array(
                'label' => 'Title'
            ))
            ->add('spot', 'choice', array(
                'label' => 'Spot',
                'choices' => $this->getAllowedSpots()
            ))
            // @todo: create own field type for view flash files.
            ->add('banner', 'file', array(
                'label' => 'Banner',
                'data_class' => null,
                'mapped' => true
            ))
            ->add('link', 'url', array(
                'label' => 'Link'
            ))
            ->add('enabled', null, array(
                'label' => 'Is enabled',
                'required' => false
            ))
        ;
    }

    protected function getAllowedSpots()
    {
        $conatiner = $this->getConfigurationPool()->getContainer();

        $spots = $conatiner->parameters['banner_options']['spots'];

        $allowedSpots = array();
        foreach($spots as $i => $spot) {
            $allowedSpots[$i] = $spot['name'];
        }

        return $allowedSpots;
    }
}