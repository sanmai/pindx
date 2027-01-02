<?php
/**
 * Copyright 2018 Alexey Kopytko <alexey@kopytko.com>
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

declare(strict_types=1);

namespace Tests\PIndxTools;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use PIndxTools\Reader;
use PIndxTools\Record;

use function Pipeline\take;

/**
 * @coversNothing
 *
 * @internal
 */
final class ValidateTest extends TestCase
{
    public static function providePostalCodeExistsCases(): iterable
    {
        if (!\file_exists(Reader::TSV_SOURCE)) {
            yield [null];

            return;
        }

        $reader = new Reader();

        yield from take($reader->read())
            ->cast(static fn (Record $record) => [$record->Index])
        ;
    }

    #[DataProvider('providePostalCodeExistsCases')]
    public function testPostalCodeExists(mixed $postalCode): void
    {
        if (null === $postalCode) {
            self::markTestSkipped('No data to test with');
        }

        $this->assertFileExists(\sprintf(
            'docs/json/%s/%s.json',
            \substr((string) $postalCode, 0, 3),
            (string) $postalCode
        ));
    }
}
