# Breaking changes: 5 -> main

Compared: `5` (f6d8181) -> `main` (a5b275c), generated 2026-12-07.

## Summary

The `main` branch drops Silverstripe Elemental 5 support (now requires Elemental ^6.0 and GridFieldExtensions ^5.2) and removes the `AddToPageExtension` class. Some labels and behaviour in the admin also change.

## Breaking changes

### PHP

- Removed class `NSWDPC\Elemental\ModelAdmin\Extensions\AddToPageExtension` (the "Add to page" dropdown and the `AddToPageID` handling on `BaseElement`). It is also removed from `_config/config.yml`. Fix: remove any references to the class in your own code or config. If you need the feature, re-implement it in your project.
- `ElementalAreaOwnerExtension` (the owner title method) now returns a different string. Before it was `Title (a Type)`. Now it is `Type - Title (#ID) - Area title - #AreaID`, and the unknown-owner text gets ` (record #ID)` appended. Code, tests or templates that rely on the old format may break.
- `ElementModelAdmin` statics (`managed_models`, `default_sort`, `menu_title`, `url_segment`, `meaningless_words`, `excluded_managed_models`) now have typed property declarations (`array` / `string`). Project subclasses that redeclare these without matching types will cause a PHP fatal error. Fix: add the same types.
- `ElementModelAdmin::getEditForm()` now removes `GridFieldSortableRows` from the GridField if that class exists. Any sortable-rows behaviour you added to this grid is gone.
- `MoveElementExtension` and `ElementSearchExtension` now use `instanceof` instead of an exact class check for the current controller. Subclasses of `ElementModelAdmin` or `ElementalAreaController` now trigger the behaviour that was previously skipped for them.
- `MoveElementExtension` now unserializes its cache with `allowed_classes => false` and discards non-array values. Old cache entries holding objects are treated as a cache miss.
- `ElementSearchExtension` now calls `getCMSEditLink()` instead of `CMSEditLink()`. This requires Elemental 6 (see Composer).

### Composer

- `dnadesign/silverstripe-elemental`: `^5 || ^6` -> `^6.0`. Elemental 5 (Silverstripe 5) is no longer supported. Upgrade to Elemental 6 first.
- `symbiote/silverstripe-gridfieldextensions`: `^4` -> `^5.2`. Upgrade this package and check any custom code that uses it.
