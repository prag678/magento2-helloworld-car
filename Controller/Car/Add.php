<?php
namespace Magediary\HelloWorld\Controller\Car;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magediary\HelloWorld\Model\Car;
use Magediary\HelloWorld\Model\ResourceModel\Car as CarResource;

class Add extends Action
{
    private $car;
    private $carResource;

    public function __construct(Context $context, Car $car, CarResource $carResource)
    {
        parent::__construct($context);
        $this->car = $car;
        $this->carResource = $carResource;
    }

    public function execute()
    {
        $data = $this->getRequest()->getParams();
        $this->car->setData($data);
        try {
            $this->carResource->save($this->car);
            $this->messageManager->addSuccessMessage("Car saved!");
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage("Failed to save.");
        }

        return $this->resultRedirectFactory->create()->setPath('helloworld/index/index');
    }
}
