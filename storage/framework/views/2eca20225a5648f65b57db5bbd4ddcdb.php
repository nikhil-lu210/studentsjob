<?php # [BlazeVersion]:{v3} ?>
<?php
if (!function_exists('_84bfbfa485ea9085ac17b4bc1ebb103a')):
function _84bfbfa485ea9085ac17b4bc1ebb103a($__blaze, $__data = [], $__attributes = [], $__slots = [], $__this = null) {
$__env = $__blaze->env;
$__slots['slot'] ??= new \Illuminate\View\ComponentSlot('');
if (($__data['attributes'] ?? null) instanceof \Illuminate\View\ComponentAttributeBag) { $__data = $__data + $__data['attributes']->all(); unset($__data['attributes']); }
extract($__slots, EXTR_SKIP); unset($__slots);
extract($__data, EXTR_SKIP);
$attributes = new \Livewire\Blaze\Runtime\BlazeAttributeBag($__attributes);
unset($__data, $__attributes);
ob_start();
?>


<?php
extract(Flux::forwardedAttributes($attributes, [
    'name',
    'descriptionTrailing',
    'description',
    'label',
    'badge',
]));
?>

<?php $descriptionTrailing = $descriptionTrailing ??= $attributes->pluck('description:trailing'); ?>

<?php
$__defaults = [
    'name' => $attributes->whereStartsWith('wire:model')->first(),
    'descriptionTrailing' => null,
    'description' => null,
    'label' => null,
    'badge' => null,
];
$name ??= $attributes['name'] ?? $__defaults['name']; unset($attributes['name']);
$descriptionTrailing ??= $attributes['description-trailing'] ?? $attributes['descriptionTrailing'] ?? $__defaults['descriptionTrailing']; unset($attributes['descriptionTrailing'], $attributes['description-trailing']);
$description ??= $attributes['description'] ?? $__defaults['description']; unset($attributes['description']);
$label ??= $attributes['label'] ?? $__defaults['label']; unset($attributes['label']);
$badge ??= $attributes['badge'] ?? $__defaults['badge']; unset($attributes['badge']);
unset($__defaults);
?>

<?php if (isset($label) || isset($description) || isset($descriptionTrailing)): ?>
    <?php

        $fieldAttributes = Flux::attributesAfter('field:', $attributes, []);
        $labelAttributes = Flux::attributesAfter('label:', $attributes, ['badge' => $badge]);
        $descriptionAttributes = Flux::attributesAfter('description:', $attributes, []);
        $errorAttributes = Flux::attributesAfter('error:', $attributes, ['name' => $name]);
    ?>
    <?php if (!function_exists('_6e9c841c7d402f8a4997a6a71793db84')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/field.blade.php'); } ?>
<?php if (isset($__slots6e9c841c7d402f8a4997a6a71793db84)) { $__slotsStack6e9c841c7d402f8a4997a6a71793db84[] = $__slots6e9c841c7d402f8a4997a6a71793db84; } ?>
<?php if (isset($__data6e9c841c7d402f8a4997a6a71793db84)) { $__dataStack6e9c841c7d402f8a4997a6a71793db84[] = $__data6e9c841c7d402f8a4997a6a71793db84; } ?>
<?php $__data6e9c841c7d402f8a4997a6a71793db84 = ['attributes' => $fieldAttributes]; ?>
<?php $__slots6e9c841c7d402f8a4997a6a71793db84 = []; ?>
<?php $__blaze->pushData($__data6e9c841c7d402f8a4997a6a71793db84); ?>
<?php ob_start(); ?>
        <?php if (isset($label)): ?>
            <?php if (!function_exists('_02faf8be80f10e679b35c243688714b6')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/label.blade.php'); } ?>
<?php if (isset($__slots02faf8be80f10e679b35c243688714b6)) { $__slotsStack02faf8be80f10e679b35c243688714b6[] = $__slots02faf8be80f10e679b35c243688714b6; } ?>
<?php if (isset($__data02faf8be80f10e679b35c243688714b6)) { $__dataStack02faf8be80f10e679b35c243688714b6[] = $__data02faf8be80f10e679b35c243688714b6; } ?>
<?php $__data02faf8be80f10e679b35c243688714b6 = ['attributes' => $labelAttributes]; ?>
<?php $__slots02faf8be80f10e679b35c243688714b6 = []; ?>
<?php $__blaze->pushData($__data02faf8be80f10e679b35c243688714b6); ?>
<?php ob_start(); ?><?php echo e($label); ?><?php $__slots02faf8be80f10e679b35c243688714b6['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots02faf8be80f10e679b35c243688714b6); ?>
<?php _02faf8be80f10e679b35c243688714b6($__blaze, $__data02faf8be80f10e679b35c243688714b6, $__blaze->mergeAttributes(['attributes' => $__data02faf8be80f10e679b35c243688714b6['attributes']]), $__slots02faf8be80f10e679b35c243688714b6, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack02faf8be80f10e679b35c243688714b6)) { $__slots02faf8be80f10e679b35c243688714b6 = array_pop($__slotsStack02faf8be80f10e679b35c243688714b6); } ?>
<?php if (! empty($__dataStack02faf8be80f10e679b35c243688714b6)) { $__data02faf8be80f10e679b35c243688714b6 = array_pop($__dataStack02faf8be80f10e679b35c243688714b6); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php if (isset($description)): ?>
            <?php if (!function_exists('_2d749477866fc1f6192c0dee0cdc5a25')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/description.blade.php'); } ?>
<?php if (isset($__slots2d749477866fc1f6192c0dee0cdc5a25)) { $__slotsStack2d749477866fc1f6192c0dee0cdc5a25[] = $__slots2d749477866fc1f6192c0dee0cdc5a25; } ?>
<?php if (isset($__data2d749477866fc1f6192c0dee0cdc5a25)) { $__dataStack2d749477866fc1f6192c0dee0cdc5a25[] = $__data2d749477866fc1f6192c0dee0cdc5a25; } ?>
<?php $__data2d749477866fc1f6192c0dee0cdc5a25 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slots2d749477866fc1f6192c0dee0cdc5a25 = []; ?>
<?php $__blaze->pushData($__data2d749477866fc1f6192c0dee0cdc5a25); ?>
<?php ob_start(); ?><?php echo e($description); ?><?php $__slots2d749477866fc1f6192c0dee0cdc5a25['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots2d749477866fc1f6192c0dee0cdc5a25); ?>
<?php _2d749477866fc1f6192c0dee0cdc5a25($__blaze, $__data2d749477866fc1f6192c0dee0cdc5a25, $__blaze->mergeAttributes(['attributes' => $__data2d749477866fc1f6192c0dee0cdc5a25['attributes']]), $__slots2d749477866fc1f6192c0dee0cdc5a25, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack2d749477866fc1f6192c0dee0cdc5a25)) { $__slots2d749477866fc1f6192c0dee0cdc5a25 = array_pop($__slotsStack2d749477866fc1f6192c0dee0cdc5a25); } ?>
<?php if (! empty($__dataStack2d749477866fc1f6192c0dee0cdc5a25)) { $__data2d749477866fc1f6192c0dee0cdc5a25 = array_pop($__dataStack2d749477866fc1f6192c0dee0cdc5a25); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>

        <?php echo e($slot); ?>


        
        <?php $__getScope = fn($scope = []) => $scope; ?><?php if (isset($scope)) $__scope = $scope; ?><?php $scope = $__getScope(scope: ['attributes' => $errorAttributes->getAttributes()]); ?>
        <?php if (!function_exists('_fc7c4606ec755a85543a9b871a7e17e7')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/error.blade.php'); } ?>
<?php $__componentData = ['attributes' => new \Illuminate\View\ComponentAttributeBag($scope['attributes'])]; ?>
<?php $__blaze->pushData($__componentData); ?>
<?php _fc7c4606ec755a85543a9b871a7e17e7($__blaze, $__componentData, $__blaze->mergeAttributes(['attributes' => $__componentData['attributes']]), [], $__this ?? (isset($this) ? $this : null)); ?>
<?php $__blaze->popData(); ?>
        <?php if (isset($__scope)) { $scope = $__scope; unset($__scope); } ?>

        <?php if (isset($descriptionTrailing)): ?>
            <?php if (!function_exists('_2d749477866fc1f6192c0dee0cdc5a25')) { require $__blaze->compile('C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux/description.blade.php'); } ?>
<?php if (isset($__slots2d749477866fc1f6192c0dee0cdc5a25)) { $__slotsStack2d749477866fc1f6192c0dee0cdc5a25[] = $__slots2d749477866fc1f6192c0dee0cdc5a25; } ?>
<?php if (isset($__data2d749477866fc1f6192c0dee0cdc5a25)) { $__dataStack2d749477866fc1f6192c0dee0cdc5a25[] = $__data2d749477866fc1f6192c0dee0cdc5a25; } ?>
<?php $__data2d749477866fc1f6192c0dee0cdc5a25 = ['attributes' => $descriptionAttributes]; ?>
<?php $__slots2d749477866fc1f6192c0dee0cdc5a25 = []; ?>
<?php $__blaze->pushData($__data2d749477866fc1f6192c0dee0cdc5a25); ?>
<?php ob_start(); ?><?php echo e($descriptionTrailing); ?><?php $__slots2d749477866fc1f6192c0dee0cdc5a25['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots2d749477866fc1f6192c0dee0cdc5a25); ?>
<?php _2d749477866fc1f6192c0dee0cdc5a25($__blaze, $__data2d749477866fc1f6192c0dee0cdc5a25, $__blaze->mergeAttributes(['attributes' => $__data2d749477866fc1f6192c0dee0cdc5a25['attributes']]), $__slots2d749477866fc1f6192c0dee0cdc5a25, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack2d749477866fc1f6192c0dee0cdc5a25)) { $__slots2d749477866fc1f6192c0dee0cdc5a25 = array_pop($__slotsStack2d749477866fc1f6192c0dee0cdc5a25); } ?>
<?php if (! empty($__dataStack2d749477866fc1f6192c0dee0cdc5a25)) { $__data2d749477866fc1f6192c0dee0cdc5a25 = array_pop($__dataStack2d749477866fc1f6192c0dee0cdc5a25); } ?>
<?php $__blaze->popData(); ?>
        <?php endif; ?>
    <?php $__slots6e9c841c7d402f8a4997a6a71793db84['slot'] = new \Illuminate\View\ComponentSlot(trim(ob_get_clean()), []); ?>
<?php $__blaze->pushSlots($__slots6e9c841c7d402f8a4997a6a71793db84); ?>
<?php _6e9c841c7d402f8a4997a6a71793db84($__blaze, $__data6e9c841c7d402f8a4997a6a71793db84, $__blaze->mergeAttributes(['attributes' => $__data6e9c841c7d402f8a4997a6a71793db84['attributes']]), $__slots6e9c841c7d402f8a4997a6a71793db84, $__this ?? (isset($this) ? $this : null)); ?>
<?php if (! empty($__slotsStack6e9c841c7d402f8a4997a6a71793db84)) { $__slots6e9c841c7d402f8a4997a6a71793db84 = array_pop($__slotsStack6e9c841c7d402f8a4997a6a71793db84); } ?>
<?php if (! empty($__dataStack6e9c841c7d402f8a4997a6a71793db84)) { $__data6e9c841c7d402f8a4997a6a71793db84 = array_pop($__dataStack6e9c841c7d402f8a4997a6a71793db84); } ?>
<?php $__blaze->popData(); ?>
<?php else: ?>
    <?php echo e($slot); ?>

<?php endif; ?>
<?php
echo ltrim(ob_get_clean());
} endif; ?><?php /**PATH C:\laragon\www\studentsjob\vendor\livewire\flux\stubs\resources\views\flux\with-field.blade.php ENDPATH**/ ?>