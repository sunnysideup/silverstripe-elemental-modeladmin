<?php

declare(strict_types=1);

namespace NSWDPC\Elemental\ModelAdmin\Extensions;

use DNADesign\Elemental\Models\BaseElement;
use DNADesign\Elemental\Models\ElementalArea;
use SilverStripe\Forms\DropdownField;
use SilverStripe\Forms\FieldList;
use SilverStripe\Core\Extension;
use Page;

/**
 * Lets an element that is not on any page yet be added to a page.
 *
 * @property BaseElement|AddToPageExtension $owner
 * @property int $AddToPageID
 */
class AddToPageExtension extends Extension
{
    public function updateCMSFields(FieldList $fields)
    {
        $owner = $this->getOwner();
        if (! $owner->exists() || $owner->getPage()) {
            return;
        }
        $fields->addFieldToTab(
            'Root.Main',
            DropdownField::create(
                'AddToPageID',
                'Add to page',
                Page::get()->sort('Title')->map('ID', 'MenuTitle')->toArray()
            )
                ->setEmptyString('(not on a page)')
                ->setDescription('This element is not on any page yet. Choose a page to add it to, then save and publish.'),
            'Title'
        );
    }

    public function onBeforeWrite()
    {
        $owner = $this->getOwner();
        $pageID = (int) $owner->AddToPageID;
        if ($pageID < 1 || $owner->getPage()) {
            return;
        }
        $page = Page::get()->byID($pageID);
        if (! $page || ! $page->hasMethod('ElementalArea')) {
            return;
        }
        $area = $page->ElementalArea();
        if (! $area->exists()) {
            $area = ElementalArea::create();
            $area->write();
            $page->ElementalAreaID = $area->ID;
            $page->write();
        }
        $owner->ParentID = $area->ID;
        $owner->AddToPageID = 0;
    }
}
