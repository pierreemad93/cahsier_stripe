<x-app-layout>
    <div class="flex w-full transition-opacity opacity-100 duration-750 lg:grow starting:opacity-0">
        <main class="flex max-w-[335px] w-full flex-col-reverse lg:max-w-4xl lg:flex-row">
            <div class="row">

                <div class="col-lg-12 m-5">
                    <div class="card" style="width: 18rem;">
                        <div class="card-body">
                            <a href="">
                                <h5 class="card-title">{{ $course->title }}</h5>
                            </a>
                            <p class="card-text">{{ $course->description }}</p>
                            <p class="card-text">{{ $course->price }}</p>
                            <a href="#" class="btn btn-primary">Add to Cart</a>
                        </div>
                    </div>
                </div>


            </div>
        </main>
    </div>
</x-app-layout>
