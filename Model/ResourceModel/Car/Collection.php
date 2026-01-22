<?php
namespace Magediary\HelloWorld\Model\ResourceModel\Car;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \Magediary\HelloWorld\Model\Car::class,
            \Magediary\HelloWorld\Model\ResourceModel\Car::class
        );
    }
}
