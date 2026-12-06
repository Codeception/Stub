<?php

declare(strict_types=1);

trait ResetMocks
{
    protected function resetMockObjects()
    {
        $refl = new ReflectionObject($this);
        while ($refl !== false) {
            // PHPUnit >= 13.x keeps mocks in a MockObjectRegistry
            if ($refl->hasProperty('mockObjectRegistry')) {
                $refl->getProperty('mockObjectRegistry')->getValue($this)->clear();
                return;
            }
            if ($refl->hasProperty('mockObjects')) {
                $refl->getProperty('mockObjects')->setValue($this, array());
                return;
            }
            $refl = $refl->getParentClass();
        }
        throw new LogicException('Unable to locate PHPUnit mock object storage');
    }
}
