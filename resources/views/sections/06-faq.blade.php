<section class="alt" id="faq"><div class="w" style="max-width:780px">
    <h2 data-i="fT"></h2><div class="bar"></div>
    <div id="fg">
        @foreach ($copy['q'] as $faq)
            @include('components.faq-item', ['faq' => $faq])
        @endforeach
    </div>
</div></section>
