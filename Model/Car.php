<?php
namespace Magediary\HelloWorld\Model;
use Magento\Framework\Model\AbstractModel;

class Car extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Magediary\HelloWorld\Model\ResourceModel\Car::class);
    }
}
