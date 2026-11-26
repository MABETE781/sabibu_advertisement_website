<section id="steps"><div class="w">
    <h2 data-i="sT"></h2><div class="bar"></div>
    <div class="grid st" id="sg">
        @foreach ($copy['s'] as $step)
            @include('components.step-card', ['step' => $step])
        @endforeach
    </div>
</div></section>
