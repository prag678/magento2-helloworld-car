<?php
namespace Magediary\HelloWorld\Block;

use Magento\Framework\View\Element\Template;
use Magediary\HelloWorld\Model\ResourceModel\Car\Collection;

class Hello extends Template
{
    protected $collection;

    public function __construct(Template\Context $context, Collection $collection, array $data = [])
    {
        parent::__construct($context, $data);
        $this->collection = $collection;
    }

    public function getAllCars() {
        return $this->collection;
    }

    public function getAddCarPostUrl() {
        return $this->getUrl('helloworld/car/add');
    }
}
