<!DOCTYPE html>
<html lang="en" data-bs-spy="scroll" data-bs-target="#navbar" data-bs-offset="70" tabindex="0">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ url('CSS/style-for-frontpage.css') }}">
    <title>Accounting Wizard</title>
    <link rel="icon" type="image/png" href="{{ asset('uploads/documents/image.png') }}">
</head>
@include('navbar')

<body data-bs-spy="scroll" data-bs-target="#navbar-example2" data-bs-offset="120">
    <!-- Page Loader -->
    <div class="page-loader" id="pageLoader">
        <img src="{{ asset('images/acc-club.jpg') }}" alt="Logo" class="loader-logo">
        <div class="loader-spinner"></div>
        <div class="loader-text">
            <div class="loader-text">
                Loading Excellence<span class="dots"></span>
            </div>

        </div>
    </div> 

    <div id="pageContent">
        <div class="scrollspy-example bg-body-tertiary p-3 rounded-2" tabindex="0">
            <h4 id="scrollspyHeading1"></h4>
            <div class="hero-section">
                <div class="hero-bg">
                    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            @foreach($groupPhoto as $index => $item)
                            <button type="button" data-bs-target="#carouselExampleIndicators"
                                data-bs-slide-to="{{ $index }}" class="{{ $loop->first ? 'active' : '' }}"
                                aria-current="{{ $loop->first ? 'true' : 'false' }}"
                                aria-label="Slide {{ $index + 1 }}">
                            </button>
                            @endforeach
                        </div>
                        <div class="carousel-inner">
                            @foreach($groupPhoto as $item)
                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                <img src="{{ asset( $item->image) }}" class="d-block w-100" alt="Event Image">
                            </div>
                            @endforeach
                        </div>

                        @if($groupPhoto->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                        @endif
                    </div>
                    <div class="hero-overlay"></div>
                    <div class="hero-content">
                        <h1 class="animate-text">Accounting Wizard Club<br>
                            <h2>Kishoreganj University</h2>
                        </h1>
                        <p class="animate-text">Learn, Lead & Level Up! Be part of our club and explore your
                            true potential.</p>
                    </div>
                </div>
            </div>
        </div>

        <!--================================= EVENTS SECTION ===========================================-->

        <div class="head-tittled animated-heading animate-on-scroll" data-animation-type="fadeInUp">
            <h4 id="scrollspyHeading2">EVENTS</h4>
        </div>
    </div>
    <div class="event-section eventPart">
        <div class="event-item" data-items-limit="3">
            @foreach($eventData as $item)
            <div class="card event event-card animate-on-scroll" data-animation-type="fadeInUp">
                <img src="{{ asset( $item->image) }}" class="card-img-top" alt="Event Image">
                <div class="card-body event-body">
                    <h5 class="card-title event-title">{{$item->title}}</h5>
                    <p class="card-title event-date">
                        <i class="fas fa-calendar"></i>
                        {{ \Carbon\Carbon::parse($item->date)->format('F d, Y') }}
                    </p>
                    <p class="card-text event-text truncated">
                        {{ $item->description }}
                    </p>
                    <button class="btn btn-primary fw-semibold common-btn show-event-btn" data-bs-toggle="modal"
                        data-bs-target="#eventModal" data-title="{{ $item->title }}"
                        data-date="{{ \Carbon\Carbon::parse($item->date)->format('F d, Y') }}"
                        data-image="{{ asset( $item->image) }}" data-description="{{ $item->description }}">
                        See Details
                    </button>
                </div>
            </div>
            @endforeach

        </div>

        <!-- Event Modal -->
        <div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="eventModalTitle">Event Title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <img id="eventModalImage" src="" alt="Event Image" class="img-fluid w-100"
                            style="height: 300px; object-fit: cover;">
                        <div class="modal-date mt-3">
                            <i class="fas fa-calendar"></i>
                            <span id="eventModalDate"></span>
                        </div>
                        <div class="modal-description mt-2" id="eventModalDescription"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-centers mt-4">
            <button id="showMoreEventsBtn" class="btn show-more-btn px-4 py-2">
                <i class="fas fa-plus-circle me-2"></i> Show More Events
            </button>
        </div>
    </div>


    <!--============================================ ABOUT SECTION ===========================================-->

    <div class="about-section-container">
        <div class="head-tittled animated-heading animate-on-scroll" data-animation-type="fadeInUp">
            <h4 id="scrollspyHeading3">ABOUT US</h4>
        </div>
        <div class="card about-card animate-on-scroll" data-animation-type="slideInLeft">
            <div class="card-body">
                <div class="col text-center">
                    <h2>{{$aboutData->title}}</h2>
                    <p class="mt-3">
                        {{$aboutData->description }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!--======================================================== NOTICE SECTION ==============================================-->

    <div class="head-tittled animated-heading animate-on-scroll" data-animation-type="fadeInUp">
        <h4 id="scrollspyHeading4">NOTICE</h4>
    </div>

    <div class="notice-section-container">
        <div class="notice-grid" data-items-limit="3">
            @if($noticeData->isNotEmpty())
            @foreach($noticeData as $item)
            <div class="card notice-card animate-on-scroll" data-animation-type="fadeInUp">
                <!-- Priority Badge - Fixed Implementation -->
                <div
                    class="priority-badge priority-{{ strtolower($item->priority) }} {{ strtolower($item->priority) }}">
                    {{ $item->priority }}
                </div>

                <h5 class="notice-title">{{ $item->title }}</h5>
                <p class="notice-date">
                    <i class="fas fa-calendar"></i>
                    {{ \Carbon\Carbon::parse($item->date)->format('F d, Y') }}
                </p>
                <p class="card-text notice-description">
                    {{ $item->description }}
                </p>
                <button class="btn btn-primary fw-semibold common-btn show-notice-btn" data-bs-toggle="modal"
                    data-bs-target="#noticeModal" data-title="{{ $item->title }}"
                    data-date="{{ \Carbon\Carbon::parse($item->date)->format('F d, Y') }}"
                    data-description="{{ $item->description }}">
                    See Details
                </button>
            </div>
            @endforeach
            @else
            <div class="col-12 text-center my-5">
                <div class="empty-notice-state p-4 rounded shadow-sm animate__animated animate__fadeIn">
                    <i class="fas fa-bell-slash fa-3x text-secondary mb-3"></i>
                    <h5 class="fw-bold text-muted">No Notices Found</h5>
                    <p class="text-muted mb-0">
                        Stay tuned! New updates will appear here soon.
                    </p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!--=========== Notice Modal =========-->
    <div class="modal fade" id="noticeModal" tabindex="-1" aria-labelledby="noticeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="noticeModalTitle">Notice Title</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-date mt-3">
                        <i class="fas fa-calendar"></i>
                        <span id="noticeModalDate"></span>
                    </div>
                    <div class="modal-description" id="noticeModalDescription"></div>
                </div>
            </div>
        </div>
    </div>

    <!--========================================= COURSES SECTION ====================================================-->

    <div class="head-tittled animated-heading animate-on-scroll" data-animation-type="fadeInUp">
        <h4 id="scrollspyHeading5">Courses</h4>
    </div>

    <div class="course-section">
        @if($courseData->isNotEmpty())
        @foreach($courseData as $item)
        <div class="course-card">
            <div class="course-image">
                <img src="{{ asset( $item->image) }}" alt="{{ $item->title }}">
            </div>

            <div class="course-content">
                <h3 class="course-title">{{ $item->title }}</h3>

                <div class="course-meta">
                    <div class="meta-item">
                        <i class="far fa-calendar-alt"></i>
                        {{ $item->s_date }} <div class="to m-2 text-primary"> to </div>{{ $item->e_date }}
                    </div>
                    <div class="meta-item">
                        <i class="far fa-clock"></i>
                        {{ $item->week ?? '8 Weeks' }}
                    </div>
                </div>

                <p class="course-description">
                    {{ Str::limit($item->description, 150) }}
                </p>

                <div class="course-footer">
                    <div class="course-price {{ $item->price == 0 ? 'free' : '' }}">
                        {{ $item->price == 0 ? 'FREE' : '৳'.$item->price }}
                    </div>
                    <button class="course-btn show-details-btn" data-course-id="{{ $item->id }}"
                        data-title="{{ $item->title }}" data-category="{{ $item->category }}"
                        data-description="{{ $item->description }}" data-image="{{ asset( $item->image) }}"
                        data-start-date="{{ $item->s_date }}" data-end-date="{{ $item->e_date }}"
                        data-duration="{{ $item->week }}"
                        data-price="{{ $item->price == 0 ? 'FREE' : '৳'.$item->price }}">
                        Show Details
                    </button>
                </div>
            </div>
        </div>
        @endforeach
        @else
        <div class="no-courses">
            <i class="fas fa-book-open"></i>
            <h4>No Courses Available</h4>
            <p>We're currently preparing new courses. Please check back soon or subscribe to our newsletter for
                updates.</p>
            <button class="btn">Notify Me</button>
        </div>
        @endif
    </div>

    <!-- Course Details Modal -->
    <div class="course-modal" id="courseModal">
        <div class="c-modal-content">
            <div class="c-modal-header">
                <div class="c-close-modal" id="closeModal">&times;</div>
                <h3 class="c-modal-title" id="modalCourseTitle"></h3>
                <div class="c-modal-subtitle" id="modalCourseCategory"></div>
            </div>

            <div class="c-modal-body">
                <div class="c-modal-image">
                    <img id="modalCourseImage" src="" alt="Course Image">
                </div>

                <div class="c-modal-details">
                    <div class="c-detail-item">
                        <div class="c-detail-label">Start Date</div>
                        <div class="c-detail-value" id="modalStartDate"></div>
                    </div>

                    <div class="c-detail-item">
                        <div class="c-detail-label">End Date</div>
                        <div class="c-detail-value" id="modalEndDate"></div>
                    </div>

                    <div class="c-detail-item">
                        <div class="c-detail-label">Duration</div>
                        <div class="c-detail-value" id="modalDuration"></div>
                    </div>

                    <div class="c-detail-item">
                        <div class="c-detail-label">Price</div>
                        <div class="c-detail-value" id="modalPrice"></div>
                    </div>
                </div>

                <div class="c-modal-description" id="modalCourseDescription"></div>
            </div>

            <div class="c-modal-footer">
                <div class="c-modal-price" id="modalFooterPrice"></div>
                <button class="c-modal-btn">Enroll Now</button>
            </div>
        </div>
    </div>

>

            </div>
        </div>
    </div>

    @include('footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize all modals
        const eventModal = new bootstrap.Modal(document.getElementById('eventModal'));
        const noticeModal = new bootstrap.Modal(document.getElementById('noticeModal'));

        // Event modal handler
        document.querySelectorAll('.show-event-btn').forEach(button => {
            button.addEventListener('click', function() {
                const title = this.getAttribute('data-title');
                const date = this.getAttribute('data-date');
                const image = this.getAttribute('data-image');
                const description = this.getAttribute('data-description');

                document.getElementById('eventModalTitle').textContent = title;
                document.getElementById('eventModalDate').textContent = date;
                document.getElementById('eventModalImage').src = image;
                document.getElementById('eventModalImage').alt = title;
                document.getElementById('eventModalDescription').textContent = description;
            });
        });

        // Notice modal handler
        document.querySelectorAll('.show-notice-btn').forEach(button => {
            button.addEventListener('click', function() {
                const title = this.getAttribute('data-title');
                const date = this.getAttribute('data-date');
                const description = this.getAttribute('data-description');

                document.getElementById('noticeModalTitle').textContent = title;
                document.getElementById('noticeModalDate').textContent = date;
                document.getElementById('noticeModalDescription').textContent = description;
            });
        });

        // Scroll animation setup
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.2
        };

        const observerCallback = (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    if (entry.target.matches(
                            '.card.event, .notice-card, .course-card, .admin-card')) {
                        const items = Array.from(entry.target.parentElement.children);
                        const index = items.indexOf(entry.target);
                        entry.target.style.setProperty('--item-index', index);
                    }
                } else {
                    entry.target.classList.remove('is-visible');
                }
            });
        };

        const observer = new IntersectionObserver(observerCallback, observerOptions);
        document.querySelectorAll('.animate-on-scroll, .animated-heading').forEach(el => observer.observe(el));

        // Hero content animation
        const heroContent = document.querySelector('.hero-content');
        if (heroContent) {
            setTimeout(() => heroContent.classList.add('is-visible'), 300);
        }

        // Show more functionality - Fixed function
        function setupShowMore(containerSelector, showMoreBtnId, linkUrl) {
            const container = document.querySelector(containerSelector);
            const showMoreBtn = document.getElementById(showMoreBtnId);

            if (!container || !showMoreBtn) {
                console.log('Container or button not found:', containerSelector, showMoreBtnId);
                return;
            }

            const initialLimit = parseInt(container.getAttribute('data-items-limit')) || 3;
            const items = Array.from(container.querySelectorAll('.card'));

            console.log('Items found:', items.length, 'Initial limit:', initialLimit);

            if (items.length === 0) {
                showMoreBtn.style.display = 'none';
                return;
            }

            // Always show the button initially, hide items beyond the initial limit
            items.forEach((item, index) => {
                if (index >= initialLimit) {
                    item.classList.add('d-none');
                }
            });

            let currentDisplayedItems = Math.min(initialLimit, items.length);

            // Only hide button if we have no additional items to show
            if (items.length <= initialLimit) {
                showMoreBtn.style.display = 'none';
                return;
            }

            // Ensure button is visible if we have items to show
            showMoreBtn.style.display = 'block';

            showMoreBtn.addEventListener("click", function(e) {
                e.preventDefault();
                const nextBatchSize = 3;
                let itemsRevealedThisClick = 0;

                // Show next batch of items
                for (let i = currentDisplayedItems; i < Math.min(items.length, currentDisplayedItems +
                        nextBatchSize); i++) {
                    if (items[i]) {
                        items[i].classList.remove('d-none');
                        observer.observe(items[i]);
                        itemsRevealedThisClick++;
                    }
                }

                currentDisplayedItems += itemsRevealedThisClick;

                // Check if all items are now visible
                if (currentDisplayedItems >= items.length) {
                    const sectionType = containerSelector.includes('event') ? 'Events' : 'Notices';
                    this.textContent = `View All ${sectionType}`;

                    // Create new button to replace the current one
                    const newBtn = this.cloneNode(true);
                    this.parentNode.replaceChild(newBtn, this);

                    // Add event listener for the new "View All" functionality
                    newBtn.addEventListener("click", function(e) {
                        e.preventDefault();
                        window.location.href = linkUrl;
                    });
                }
            });
        }

        // Initialize show more for events
        setupShowMore('.event-item', 'showMoreEventsBtn', "/all-event");

        // Course modal functionality - Fixed implementation
        const showDetailsBtns = document.querySelectorAll('.show-details-btn');
        const courseModal = document.getElementById('courseModal');
        const closeModalBtn = document.getElementById('closeModal');

        // Show modal with course data
        showDetailsBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Extract course data from data attributes
                const courseData = {
                    id: this.getAttribute('data-course-id'),
                    title: this.getAttribute('data-title'),
                    category: this.getAttribute('data-category'),
                    description: this.getAttribute('data-description'),
                    image: this.getAttribute('data-image'),
                    startDate: this.getAttribute('data-start-date'),
                    endDate: this.getAttribute('data-end-date'),
                    duration: this.getAttribute('data-duration'),
                    price: this.getAttribute('data-price')
                };

                // Populate modal content
                document.getElementById('modalCourseTitle').textContent = courseData.title;
                document.getElementById('modalCourseCategory').textContent = courseData
                    .category;
                document.getElementById('modalCourseDescription').textContent = courseData
                    .description;
                document.getElementById('modalCourseImage').src = courseData.image;
                document.getElementById('modalCourseImage').alt = courseData.title;
                document.getElementById('modalStartDate').textContent = courseData.startDate;
                document.getElementById('modalEndDate').textContent = courseData.endDate;
                document.getElementById('modalDuration').textContent = courseData.duration;
                document.getElementById('modalPrice').textContent = courseData.price;
                document.getElementById('modalFooterPrice').textContent = courseData.price;

                // Highlight if course is FREE
                const priceElement = document.getElementById('modalPrice');
                const footerPriceElement = document.getElementById('modalFooterPrice');
                if (courseData.price === 'FREE') {
                    priceElement.classList.add('free');
                    footerPriceElement.classList.add('free');
                } else {
                    priceElement.classList.remove('free');
                    footerPriceElement.classList.remove('free');
                }

                // Show the modal
                courseModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        // Close modal on close button click
        if (closeModalBtn) {
            closeModalBtn.addEventListener('click', closeModal);
        }

        // Close modal on background click
        if (courseModal) {
            courseModal.addEventListener('click', function(e) {
                if (e.target === courseModal) {
                    closeModal();
                }
            });
        }

        // Close modal on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Function to close modal
        function closeModal() {
            if (courseModal) {
                courseModal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        }
    });
    </script>
    <script>
    window.addEventListener('load', () => {
        setTimeout(() => {
            document.getElementById('pageLoader').classList.add('hidden');
            document.body.classList.add('loaded');
        }, 1200);
    });
    </script>


</body>

</html>