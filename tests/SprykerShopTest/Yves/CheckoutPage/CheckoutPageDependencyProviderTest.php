<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerShopTest\Yves\CheckoutPage;

use Codeception\Test\Unit;
use Spryker\Yves\Kernel\Container;
use Spryker\Yves\Money\Plugin\MoneyPlugin;
use SprykerShop\Yves\CheckoutPage\CheckoutPageDependencyProvider;

/**
 * @group SprykerShop
 * @group Yves
 * @group CheckoutPage
 * @group CheckoutPageDependencyProviderTest
 */
class CheckoutPageDependencyProviderTest extends Unit
{
    public function testProvideDependenciesProvidesMoneyPluginFromMoneyModule(): void
    {
        // Arrange
        $container = new Container();

        // Act
        (new CheckoutPageDependencyProvider())->provideDependencies($container);

        // Assert
        $this->assertInstanceOf(MoneyPlugin::class, $container->get(CheckoutPageDependencyProvider::PLUGIN_MONEY));
    }
}
