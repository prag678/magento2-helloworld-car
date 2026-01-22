<?php
namespace Magediary\HelloWorld\Setup;

use Magento\Framework\Setup\InstallSchemaInterface;
use Magento\Framework\Setup\SchemaSetupInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\DB\Ddl\Table;

class InstallSchema implements InstallSchemaInterface
{
    public function install(SchemaSetupInterface $setup, ModuleContextInterface $context)
    {
        $setup->startSetup();
        if (!$setup->tableExists('my_cars')) {
            $table = $setup->getConnection()->newTable(
                $setup->getTable('my_cars')
            )->addColumn('car_id', Table::TYPE_INTEGER, null, [
                'identity' => true, 'nullable' => false, 'primary' => true, 'unsigned' => true
            ], 'Car ID')
            ->addColumn('manufacturer', Table::TYPE_TEXT, 255, ['nullable' => false], 'Manufacturer')
            ->addColumn('model', Table::TYPE_TEXT, 255, ['nullable' => false], 'Model');
            $setup->getConnection()->createTable($table);
        }
        $setup->endSetup();
    }
}
