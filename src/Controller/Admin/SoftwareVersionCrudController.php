<?php

namespace App\Controller\Admin;

use App\Entity\SoftwareVersion;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

final class SoftwareVersionCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return SoftwareVersion::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Software version')
            ->setEntityLabelInPlural('Software versions')
            ->setPageTitle('index', 'Firmware rows (order matters for duplicate matches)')
            ->setDefaultSort(['sortOrder' => 'ASC'])
            ->setPaginatorPageSize(200);
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->onlyOnIndex();
        yield IntegerField::new('sortOrder')
            ->setHelp('Rows are checked from smallest to largest. When two rows share the same customer version string, the smaller sort order wins.');
        yield TextField::new('name')
            ->setLabel('Product line (e.g. MMI Prime CIC, LCI MMI Prime NBT)');
        yield TextField::new('systemVersion')
            ->setLabel('Display version (with v prefix in UI)');
        yield TextField::new('systemVersionAlt')
            ->setLabel('Match key (what customers type, without required v)');
        yield TextareaField::new('link')
            ->setLabel('Main download link (Google Drive folder)');
        yield TextareaField::new('st')
            ->setLabel('ST hardware link');
        yield TextareaField::new('gd')
            ->setLabel('GD hardware link');
        yield BooleanField::new('latest')
            ->setHelp('If enabled, customers on this version see “up to date” with no download links.');
    }
}
