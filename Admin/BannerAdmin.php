<?php

namespace Axioma\BannerBundle\Admin;

use Sonata\AdminBundle\Admin\Admin;
use Sonata\AdminBundle\Datagrid\DatagridMapper;
use Sonata\AdminBundle\Datagrid\ListMapper;
use Sonata\AdminBundle\Form\FormMapper;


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
            ->add('title');
    }

    /**
     * {@inheritDoc}
     */
    protected function configureListFields(ListMapper $listMapper)
    {
        $listMapper
            ->add('title', null, array(
                'sortable' => false
            ))
            ->add('banner', null, array(
                'template' => 'BannerBundle:Banner:admin_show.html.twig',
                'sortable' => false
            ))
            ->add('spot', null, array(
                'sortable' => false
            ))
            ->add('isActive', null, array(
                'sortable' => false,
                'editable' => true
            ))
            ->add('_action', '_action', array(
                'actions' => array(
                    'edit' => array(),
                    'delete' => array()
                )
            ));
    }

    /**
     * {@inheritDoc}
     */
    protected function configureFormFields(FormMapper $formMapper)
    {
        $formMapper
            ->add('title')
            ->add('spot', 'choice', array(
                'choices' => $this->getAllowedSpots()
            ))
            // @todo: create own field type for view flash files.
            ->add('banner', 'file', array(
                'data_class' => null,
                'mapped' => true
            ))
            ->add('link', 'url')
            ->add('isActive', null, array(
                'required' => false
            ));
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