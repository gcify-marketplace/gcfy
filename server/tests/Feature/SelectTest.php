<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class SelectTest extends TestCase
{
    public function test_it_renders_name_and_value_and_options(): void
    {
        $html = Blade::render('<x-ui.select name="subject" id="subject" value="math"><option value="math">Math</option><option value="english">English</option></x-ui.select>');

        $this->assertStringContainsString('name="subject"', $html);
        $this->assertStringContainsString('id="subject"', $html);
        $this->assertStringContainsString('value="math"', $html);
        $this->assertStringContainsString('Math', $html);
        $this->assertStringContainsString('English', $html);
    }

    public function test_it_repopulates_from_old_input(): void
    {
        request()->merge(['subject' => 'english']);

        $html = Blade::render('<x-ui.select name="subject" id="subject" value="math"><option value="math">Math</option><option value="english">English</option></x-ui.select>', [], [], 'html');

        $this->assertStringContainsString('value="english"', $html);
    }

    public function test_it_renders_required_and_disabled(): void
    {
        $html = Blade::render('<x-ui.select name="subject" required disabled><option value="math">Math</option></x-ui.select>');

        $this->assertStringContainsString('required', $html);
        $this->assertStringContainsString('disabled', $html);
    }

    public function test_it_supports_dynamic_options(): void
    {
        $html = Blade::render('<x-ui.select name="subject" id="subject-dynamic" placeholder="Pick one"><template x-for="item in [\'a\', \'b\', \'c\']" :key="item"><option :value="item" x-text="item"></option></template></x-ui.select>');

        $this->assertStringContainsString('name="subject"', $html);
        $this->assertStringContainsString('subject-dynamic', $html);
    }

    public function test_it_renders_no_name_when_not_given(): void
    {
        $html = Blade::render('<x-ui.select id="subject" placeholder="Select"><option value="math">Math</option></x-ui.select>');

        $this->assertStringNotContainsString(' name="', $html);
        $this->assertStringContainsString('id="subject"', $html);
    }
    public function test_it_renders_error_styling_when_server_error_prop_is_true(): void
    {
        $html = Blade::render("<x-ui.select id=\"subject\" required :error=\"true\"><option value=\"math\">Math</option></x-ui.select>");

        $this->assertStringContainsString("border-red-400", $html);
        $this->assertStringContainsString("focus:!border-red-400", $html);
    }

    public function test_it_renders_aria_invalid_when_error_prop_is_true(): void
    {
        $html = Blade::render("<x-ui.select id=\"subject\" :error=\"true\"><option value=\"math\">Math</option></x-ui.select>");

        $this->assertStringContainsString("aria-invalid=\"true\"", $html);
    }

    public function test_it_forwards_x_bind_attributes_to_native_select(): void
    {
        $html = Blade::render("<x-ui.select id=\"subject\" x-bind:aria-invalid=\"true\"><option value=\"math\">Math</option></x-ui.select>");

        $this->assertStringContainsString("x-bind:aria-invalid=\"true\"", $html);
    }
}

