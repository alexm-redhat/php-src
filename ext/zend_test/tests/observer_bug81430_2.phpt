--TEST--
Bug #81430 (Attribute instantiation leaves dangling execute_data pointer)
--EXTENSIONS--
zend_test
--INI--
zend_test.observer.enabled=1
zend_test.observer.show_output=1
zend_test.observer.observe_all=1
--FILE--
<?php

#[\Attribute]
class A {
    public function __construct() {
        var_dump(new class { public function __debugInfo() { return ''; } }); // cause a bailout
    }
}

#[A]
function B() {}

$r = new \ReflectionFunction("B");
call_user_func([$r->getAttributes(A::class)[0], 'newInstance']);
?>
--EXPECTF--
<!-- init '%s' -->
<file '%s'>
  <!-- init A::__construct() -->
  <A::__construct>
    <!-- init class@anonymous::__debugInfo() -->
    <class@anonymous::__debugInfo>
    </class@anonymous::__debugInfo>

Fatal error: __debuginfo() must return an array in %s on line %d
  </A::__construct>
</file '%s'>
