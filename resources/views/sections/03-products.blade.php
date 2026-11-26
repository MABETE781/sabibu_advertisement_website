<section id="products"><div class="w">
    <h2 data-i="pT"></h2><div class="bar"></div>
    <div class="grid" id="pg">
        @include('categories.01-savings', ['product' => $copy['p'][0]])
        @include('categories.02-business-loans', ['product' => $copy['p'][1]])
        @include('categories.03-insurance', ['product' => $copy['p'][2]])
        @include('categories.04-investments', ['product' => $copy['p'][3]])
    </div>
</div></section>
