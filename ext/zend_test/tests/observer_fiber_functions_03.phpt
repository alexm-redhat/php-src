--TEST--
Observer: Function observing in fibers with bailout in fiber
--EXTENSIONS--
zend_test
--INI--
zend_test.observer.enabled=1
zend_test.observer.show_output=1
zend_test.observer.observe_all=1
zend_test.observer.fiber_init=1
zend_test.observer.fiber_switch=1
zend_test.observer.fiber_destroy=1
--FILE--
<?php

$notBailedOutFiber = new Fiber(function (): void {
    var_dump(1);
    Fiber::suspend();
});

$notBailedOutFiber->start();

$fiber = new Fiber(function (): void {
    var_dump(2);
    Fiber::suspend();
    var_dump(new class { public function __debugInfo() { return ''; } }); // cause a bailout
});

$fiber->start();
$fiber->resume();

?>
--EXPECTF--
<!-- init '%s' -->
<file '%s'>
<!-- alloc: %s -->
<!-- switching from fiber %s to %s -->
<init '%s'>
  <!-- init {closure}() -->
  <{closure}>
int(1)
<!-- switching from fiber %s to %s -->
<suspend '%s'>
<!-- alloc: %s -->
<!-- switching from fiber %s to %s -->
<init '%s'>
    <!-- init {closure}() -->
    <{closure}>
int(2)
<!-- switching from fiber %s to %s -->
<suspend '%s'>
<!-- switching from fiber %s to %s -->
<resume '%s'>
      <!-- init class@anonymous::__debugInfo() -->
      <class@anonymous::__debugInfo>
      </class@anonymous::__debugInfo>

Fatal error: __debuginfo() must return an array in %s on line %d
<!-- switching from fiber %s to %s -->
<returned '%s'>
<!-- destroy: %s -->
    </{closure}>
  </file '%s'>