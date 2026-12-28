<?php

/**
 * This file is part of PHP Mess Detector.
 *
 * Copyright (c) Manuel Pichler <mapi@phpmd.org>.
 * All rights reserved.
 *
 * Licensed under BSD License
 * For full copyright and license information, please see the LICENSE file.
 * Redistributions of files must retain the above copyright notice.
 *
 * @author Manuel Pichler <mapi@phpmd.org>
 * @copyright Manuel Pichler. All rights reserved.
 * @license https://opensource.org/licenses/bsd-license.php BSD License
 * @link http://phpmd.org/
 */

namespace PHPMD\Node;

use PDepend\Source\AST\ASTClass;

/**
 * Wrapper around PHP_Depend's class objects.
 *
 * @extends AbstractTypeNode<ASTClass>
 */
class ClassNode extends AbstractTypeNode
{
    /**
     * Checks if the given name refers to this class. In code with a namespace
     * PDepend resolves the class names: inside of <b>App\Foo</b> the reference
     * in <b>Foo::bar()</b> has the image <b>App\Foo</b>.
     *
     * @internal
     */
    public function isNamed(string $name): bool
    {
        return (
            strcasecmp($name, $this->getImage()) === 0 ||
            strcasecmp(ltrim($name, '\\'), ltrim($this->getFullQualifiedName(), '\\')) === 0
        );
    }
}
