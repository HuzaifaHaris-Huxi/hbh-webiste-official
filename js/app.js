document.addEventListener('DOMContentLoaded', () => {
    /**
     * Hero Background Slider
     */
    const slides = document.querySelectorAll('.hero-slide');
    if (slides.length > 1) {
        let currentSlide = 0;
        
        const nextSlide = () => {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        };

        // Transition every 6 seconds
        setInterval(nextSlide, 6000);
    }

    /**
     * Sticky Header Interaction
     */
    const header = document.querySelector('header');
    const topBar = document.querySelector('.top-bar');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 40) {
            header.classList.add('sticky-header');
        } else {
            header.classList.remove('sticky-header');
        }
    });

    /**
     * Filter Tab Interaction
     */
    const filterTabs = document.querySelectorAll('.filter-tab');
    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            console.log('Active Filter:', tab.textContent);
        });
    });

    /**
     * Search Button Interaction (Ajax Placeholder)
     */
    const searchBtn = document.querySelector('.search-submit-btn');
    if (searchBtn) {
        searchBtn.addEventListener('click', () => {
            const btnText = searchBtn.querySelector('span');
            const btnIcon = searchBtn.querySelector('.icon-svg');
            
            if (btnText) btnText.textContent = 'Searching...';
            if (btnIcon) {
                btnIcon.outerHTML = `<svg class="icon-svg spin" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M12 4V2C6.48 2 2 6.48 2 12h2c0-4.41 3.59-8 8-8zm0 14v2c5.52 0 10-4.48 10-10h-2c0 4.41-3.59 8-8 8z"/></svg>`;
            }
            
            // Simulating Ajax call
            setTimeout(() => {
                if (btnText) btnText.textContent = 'Search';
                const currentIcon = searchBtn.querySelector('.icon-svg');
                if (currentIcon) {
                    currentIcon.outerHTML = `<svg class="icon-svg icon-search" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="14" height="14" fill="currentColor" style="margin-right: 2px;"><path d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z"/></svg>`;
                }
                console.log('Search completed via Ajax');
            }, 1500);
        });
    }

    /**
     * Mobile Menu Toggle
     */
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('navLinks');
    
    if (hamburger && navLinks) {
        hamburger.addEventListener('click', (e) => {
            e.stopPropagation();
            hamburger.classList.toggle('active');
            navLinks.classList.toggle('active');
        });

        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!navLinks.contains(e.target) && !hamburger.contains(e.target)) {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
            }
        });
    }

    /**
     * Mobile Dropdowns
     */
    const dropdowns = document.querySelectorAll('.dropdown');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('click', (e) => {
            if (window.innerWidth <= 1024) {
                // Toggle active class to show dropdown content on mobile
                dropdown.classList.toggle('active');
            }
        });
    });

    // Prevent default behavior for placeholder href="#" links to avoid redirects with <base> tag
    document.addEventListener('click', (e) => {
        const anchor = e.target.closest('a');
        if (anchor && anchor.getAttribute('href') === '#') {
            e.preventDefault();
        }
    });

    console.log('EverGreen UI initialized successfully');
    // FAQ Accordion
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
        const header = item.querySelector('.faq-header');
        header.addEventListener('click', () => {
            const isActive = item.classList.contains('active');
            
            // Close all items
            faqItems.forEach(i => i.classList.remove('active'));
            
            // If not previously active, open it
            if (!isActive) {
                item.classList.add('active');
            }
        });
    });

    /**
     * Search Page Logic
     */
    if (document.body.classList.contains('search-page')) {
        const selectWrappers = document.querySelectorAll('.custom-select-wrapper');
        const selectedFiltersContainer = document.getElementById('selectedFilters');
        const mainSearchInput = document.getElementById('mainSearchInput');
        const locationSuggestions = document.getElementById('locationSuggestions');
        const selectedLocationsContainer = document.getElementById('selectedLocationsContainer');
        const btnAddLocation = document.getElementById('btnAddLocation');
        const locationSearchWrapper = document.getElementById('locationSearchWrapper');

        const mobileSearchInput = document.getElementById('mobileSearchInput');
        const mobileLocationSuggestions = document.getElementById('mobileLocationSuggestions');
        const mobileSelectedLocationsContainer = document.getElementById('mobileSelectedLocationsContainer');
        const btnMobileClearSearch = document.getElementById('btnMobileClearSearch');
        const btnMobileSearchSubmit = document.getElementById('btnMobileSearchSubmit');

        let selectedLocations = [];

        // --- Mobile Filter Drawer Toggle Logic ---
        const btnMobileFilterToggle = document.getElementById('btnMobileFilterToggle');
        const btnCloseFilterDrawer = document.getElementById('btnCloseFilterDrawer');
        const stickyFilterBar = document.getElementById('stickyFilterBar');
        const filterOverlay = document.getElementById('filterOverlay');
        const btnDrawerApplyMobile = document.getElementById('btnDrawerApplyMobile');
        const btnDrawerClearMobile = document.getElementById('btnDrawerClearMobile');

        if (btnMobileFilterToggle && stickyFilterBar && filterOverlay) {
            const openDrawer = () => {
                stickyFilterBar.classList.add('open');
                filterOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            };

            const closeDrawer = () => {
                stickyFilterBar.classList.remove('open');
                filterOverlay.classList.remove('active');
                document.body.style.overflow = '';
            };

            btnMobileFilterToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                openDrawer();
            });

            if (btnCloseFilterDrawer) {
                btnCloseFilterDrawer.addEventListener('click', closeDrawer);
            }

            filterOverlay.addEventListener('click', closeDrawer);

            // Close drawer if window is resized above 768px
            window.addEventListener('resize', () => {
                if (window.innerWidth > 768) {
                    closeDrawer();
                }
            });
        }

        // Apply and Clear buttons event forwarding on mobile
        if (btnDrawerApplyMobile) {
            btnDrawerApplyMobile.addEventListener('click', () => {
                const searchSubmitBtn = document.querySelector('.search-submit-btn-rect');
                if (searchSubmitBtn) {
                    searchSubmitBtn.click();
                }
            });
        }

        if (btnDrawerClearMobile) {
            btnDrawerClearMobile.addEventListener('click', () => {
                const btnClearFilters = document.getElementById('btnClearFilters');
                if (btnClearFilters) {
                    btnClearFilters.click();
                }
            });
        }
        
        const renderPills = () => {
            if (!selectedLocationsContainer) return;
            selectedLocationsContainer.innerHTML = '';
            
            if (mobileSelectedLocationsContainer) {
                mobileSelectedLocationsContainer.innerHTML = '';
                mobileSelectedLocationsContainer.style.display = selectedLocations.length > 0 ? 'flex' : 'none';
            }
            
            const existingList = document.getElementById('selectedLocationsList');
            if (existingList) existingList.remove();
            
            const existingMobileList = document.getElementById('mobileSelectedLocationsList');
            if (existingMobileList) existingMobileList.remove();

            if (selectedLocations.length === 1) {
                const loc = selectedLocations[0];
                
                const createPillElement = (isMobile) => {
                    const pill = document.createElement('div');
                    pill.className = 'location-pill';
                    
                    const text = document.createElement('span');
                    text.textContent = loc;
                    
                    const closeBtn = document.createElement('span');
                    closeBtn.className = 'location-pill-close';
                    closeBtn.setAttribute('aria-label', 'Remove ' + loc);
                    closeBtn.setAttribute('role', 'button');
                    closeBtn.innerHTML = `<svg class="icon-svg location-pill-close-svg" viewBox="0 0 24 24" style="width: 10px; height: 10px; fill: currentColor; display: inline-block; vertical-align: middle;"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>`;
                    
                    closeBtn.addEventListener('click', (e) => {
                        e.stopPropagation();
                        selectedLocations = [];
                        renderPills();
                    });
                    
                    pill.appendChild(text);
                    pill.appendChild(closeBtn);
                    return pill;
                };

                selectedLocationsContainer.appendChild(createPillElement(false));
                if (mobileSelectedLocationsContainer) {
                    mobileSelectedLocationsContainer.appendChild(createPillElement(true));
                }
            } else if (selectedLocations.length > 1) {
                const summaryPill = document.createElement('div');
                summaryPill.className = 'location-pill';
                summaryPill.style.cursor = 'pointer';
                summaryPill.innerHTML = `<span>${selectedLocations.length} Locations</span><svg class="icon-svg" viewBox="0 0 24 24" style="width: 10px; height: 10px; margin-left: 6px; fill: currentColor; opacity: 0.7; display: inline-block; vertical-align: middle;"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg>`;
                selectedLocationsContainer.appendChild(summaryPill);

                let mobileSummaryPill;
                if (mobileSelectedLocationsContainer) {
                    mobileSummaryPill = document.createElement('div');
                    mobileSummaryPill.className = 'location-pill';
                    mobileSummaryPill.style.cursor = 'pointer';
                    mobileSummaryPill.innerHTML = `<span>${selectedLocations.length} Locations</span><svg class="icon-svg" viewBox="0 0 24 24" style="width: 10px; height: 10px; margin-left: 6px; fill: currentColor; opacity: 0.7; display: inline-block; vertical-align: middle;"><path d="M16.59 8.59L12 13.17 7.41 8.59 6 10l6 6 6-6z"/></svg>`;
                    mobileSelectedLocationsContainer.appendChild(mobileSummaryPill);
                }

                const createListDropdown = (id, parentWrapper) => {
                    const listDropdown = document.createElement('div');
                    listDropdown.id = id;
                    listDropdown.className = 'suggestions-dropdown';
                    listDropdown.style.top = 'calc(100% + 5px)';
                    
                    [...selectedLocations].reverse().forEach((loc) => {
                        const item = document.createElement('div');
                        item.className = 'suggestion-item';
                        item.style.display = 'flex';
                        item.style.justifyContent = 'space-between';
                        item.style.cursor = 'default';
                        
                        const textWrap = document.createElement('div');
                        textWrap.innerHTML = `<svg class="icon-svg suggestion-item-icon" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 8px; display: inline-block; vertical-align: middle;"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>${loc}`;
                        
                        const removeBtn = document.createElement('span');
                        removeBtn.innerHTML = `<svg class="icon-svg" viewBox="0 0 24 24" style="width: 12px; height: 12px; fill: #dc3545; display: inline-block; vertical-align: middle;"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg>`;
                        removeBtn.style.cursor = 'pointer';
                        removeBtn.style.padding = '5px';
                        
                        removeBtn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            const idx = selectedLocations.indexOf(loc);
                            if (idx > -1) {
                                selectedLocations.splice(idx, 1);
                                renderPills();
                                if (selectedLocations.length > 1) {
                                    const newList = document.getElementById(id);
                                    if (newList) newList.style.display = 'block';
                                }
                            }
                        });
                        
                        item.appendChild(textWrap);
                        item.appendChild(removeBtn);
                        listDropdown.appendChild(item);
                    });
                    
                    if (parentWrapper) {
                        parentWrapper.appendChild(listDropdown);
                    }
                    
                    return listDropdown;
                };

                const listDropdown = createListDropdown('selectedLocationsList', locationSearchWrapper);
                
                summaryPill.addEventListener('click', (e) => {
                    e.stopPropagation();
                    if (locationSuggestions) locationSuggestions.style.display = 'none';
                    if (mainSearchInput) mainSearchInput.setAttribute('aria-expanded', 'false');
                    const isVisible = listDropdown.style.display === 'block';
                    listDropdown.style.display = isVisible ? 'none' : 'block';
                });

                if (mobileSelectedLocationsContainer && mobileSummaryPill) {
                    const mobileSearchWrapper = mobileSearchInput ? mobileSearchInput.parentElement : null;
                    const mobileListDropdown = createListDropdown('mobileSelectedLocationsList', mobileSearchWrapper);
                    
                    mobileSummaryPill.addEventListener('click', (e) => {
                        e.stopPropagation();
                        if (mobileLocationSuggestions) mobileLocationSuggestions.style.display = 'none';
                        if (mobileSearchInput) mobileSearchInput.setAttribute('aria-expanded', 'false');
                        const isVisible = mobileListDropdown.style.display === 'block';
                        mobileListDropdown.style.display = isVisible ? 'none' : 'block';
                    });
                }
            }

            if (btnAddLocation) {
                if (selectedLocations.length > 0) {
                    btnAddLocation.style.display = 'flex';
                } else {
                    btnAddLocation.style.display = 'none';
                }
            }
        };

        // Autocomplete Logic
        if (mainSearchInput && locationSuggestions && window.hbhLocations) {
            let highlightedIndex = -1;
            
            const renderSuggestions = (query) => {
                locationSuggestions.innerHTML = '';
                highlightedIndex = -1;
                const q = query ? query.toLowerCase() : '';
                const matches = window.hbhLocations.filter(loc => loc.toLowerCase().includes(q) && !selectedLocations.includes(loc));
                
                if (matches.length > 0) {
                    matches.forEach((match, index) => {
                        const div = document.createElement('div');
                        div.className = 'suggestion-item';
                        div.setAttribute('role', 'option');
                        div.dataset.index = index;
                        div.innerHTML = `<svg class="icon-svg suggestion-item-icon" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 8px; display: inline-block; vertical-align: middle;"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>${match}`;
                        
                        div.addEventListener('click', (e) => {
                            e.stopPropagation();
                            selectSuggestion(match);
                        });
                        locationSuggestions.appendChild(div);
                    });
                    locationSuggestions.style.display = 'block';
                    mainSearchInput.setAttribute('aria-expanded', 'true');
                } else {
                    locationSuggestions.style.display = 'none';
                    mainSearchInput.setAttribute('aria-expanded', 'false');
                }
            };

            const selectSuggestion = (match) => {
                selectedLocations.push(match);
                mainSearchInput.value = '';
                locationSuggestions.style.display = 'none';
                mainSearchInput.setAttribute('aria-expanded', 'false');
                renderPills();
                mainSearchInput.focus();
            };

            const updateHighlight = () => {
                const items = locationSuggestions.querySelectorAll('.suggestion-item');
                items.forEach((item, index) => {
                    if (index === highlightedIndex) {
                        item.classList.add('highlighted');
                        item.scrollIntoView({ block: 'nearest' });
                    } else {
                        item.classList.remove('highlighted');
                    }
                });
            };

            mainSearchInput.addEventListener('input', (e) => {
                renderSuggestions(e.target.value);
            });

            mainSearchInput.addEventListener('focus', (e) => {
                renderSuggestions(e.target.value);
            });

            mainSearchInput.addEventListener('keydown', (e) => {
                const items = locationSuggestions.querySelectorAll('.suggestion-item');
                const isDropdownVisible = locationSuggestions.style.display === 'block';

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (isDropdownVisible && items.length > 0) {
                        highlightedIndex = (highlightedIndex + 1) % items.length;
                        updateHighlight();
                    } else {
                        renderSuggestions(mainSearchInput.value);
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (isDropdownVisible && items.length > 0) {
                        highlightedIndex = (highlightedIndex - 1 + items.length) % items.length;
                        updateHighlight();
                    }
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (isDropdownVisible && highlightedIndex >= 0 && items[highlightedIndex]) {
                        selectSuggestion(items[highlightedIndex].textContent);
                    } else if (mainSearchInput.value.trim() !== '') {
                        selectSuggestion(mainSearchInput.value.trim());
                    }
                } else if (e.key === 'Backspace' && mainSearchInput.value === '' && selectedLocations.length > 0) {
                    selectedLocations.pop();
                    renderPills();
                    renderSuggestions(''); // Refresh dropdown
                } else if (e.key === 'Escape') {
                    locationSuggestions.style.display = 'none';
                    mainSearchInput.setAttribute('aria-expanded', 'false');
                }
            });

            if (btnAddLocation) {
                btnAddLocation.addEventListener('click', (e) => {
                    e.stopPropagation();
                    mainSearchInput.focus();
                    renderSuggestions(mainSearchInput.value);
                });
            }

            document.addEventListener('click', (e) => {
                if (!mainSearchInput.contains(e.target) && !locationSuggestions.contains(e.target) && (!btnAddLocation || !btnAddLocation.contains(e.target))) {
                    locationSuggestions.style.display = 'none';
                    mainSearchInput.setAttribute('aria-expanded', 'false');
                }
                const listDropdown = document.getElementById('selectedLocationsList');
                if (listDropdown && !listDropdown.contains(e.target)) {
                    listDropdown.style.display = 'none';
                }
            });
        }

        // Mobile Autocomplete and Submit Logic
        if (mobileSearchInput && mobileLocationSuggestions && window.hbhLocations) {
            let mobileHighlightedIndex = -1;
            
            const renderMobileSuggestions = (query) => {
                mobileLocationSuggestions.innerHTML = '';
                mobileHighlightedIndex = -1;
                const q = query ? query.toLowerCase() : '';
                const matches = window.hbhLocations.filter(loc => loc.toLowerCase().includes(q) && !selectedLocations.includes(loc));
                
                if (matches.length > 0) {
                    matches.forEach((match, index) => {
                        const div = document.createElement('div');
                        div.className = 'suggestion-item';
                        div.setAttribute('role', 'option');
                        div.dataset.index = index;
                        div.innerHTML = `<svg class="icon-svg suggestion-item-icon" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 8px; display: inline-block; vertical-align: middle;"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>${match}`;
                        
                        div.addEventListener('click', (e) => {
                            e.stopPropagation();
                            selectMobileSuggestion(match);
                        });
                        mobileLocationSuggestions.appendChild(div);
                    });
                    mobileLocationSuggestions.style.display = 'block';
                    mobileSearchInput.setAttribute('aria-expanded', 'true');
                } else {
                    mobileLocationSuggestions.style.display = 'none';
                    mobileSearchInput.setAttribute('aria-expanded', 'false');
                }
            };

            const selectMobileSuggestion = (match) => {
                selectedLocations.push(match);
                mobileSearchInput.value = '';
                mobileLocationSuggestions.style.display = 'none';
                mobileSearchInput.setAttribute('aria-expanded', 'false');
                if (btnMobileClearSearch) btnMobileClearSearch.style.display = 'none';
                renderPills();
                mobileSearchInput.focus();
            };

            const updateMobileHighlight = () => {
                const items = mobileLocationSuggestions.querySelectorAll('.suggestion-item');
                items.forEach((item, index) => {
                    if (index === mobileHighlightedIndex) {
                        item.classList.add('highlighted');
                        item.scrollIntoView({ block: 'nearest' });
                    } else {
                        item.classList.remove('highlighted');
                    }
                });
            };

            mobileSearchInput.addEventListener('input', (e) => {
                const val = e.target.value;
                if (btnMobileClearSearch) {
                    btnMobileClearSearch.style.display = val.length > 0 ? 'inline-flex' : 'none';
                }
                renderMobileSuggestions(val);
            });

            mobileSearchInput.addEventListener('focus', (e) => {
                renderMobileSuggestions(e.target.value);
            });

            mobileSearchInput.addEventListener('keydown', (e) => {
                const items = mobileLocationSuggestions.querySelectorAll('.suggestion-item');
                const isDropdownVisible = mobileLocationSuggestions.style.display === 'block';

                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    if (isDropdownVisible && items.length > 0) {
                        mobileHighlightedIndex = (mobileHighlightedIndex + 1) % items.length;
                        updateMobileHighlight();
                    } else {
                        renderMobileSuggestions(mobileSearchInput.value);
                    }
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (isDropdownVisible && items.length > 0) {
                        mobileHighlightedIndex = (mobileHighlightedIndex - 1 + items.length) % items.length;
                        updateMobileHighlight();
                    }
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (isDropdownVisible && mobileHighlightedIndex >= 0 && items[mobileHighlightedIndex]) {
                        selectMobileSuggestion(items[mobileHighlightedIndex].textContent);
                    } else if (mobileSearchInput.value.trim() !== '') {
                        selectMobileSuggestion(mobileSearchInput.value.trim());
                    } else {
                        const searchSubmitBtn = document.querySelector('.search-submit-btn-rect');
                        if (searchSubmitBtn) searchSubmitBtn.click();
                    }
                } else if (e.key === 'Backspace' && mobileSearchInput.value === '' && selectedLocations.length > 0) {
                    selectedLocations.pop();
                    renderPills();
                    renderMobileSuggestions(''); // Refresh dropdown
                } else if (e.key === 'Escape') {
                    mobileLocationSuggestions.style.display = 'none';
                    mobileSearchInput.setAttribute('aria-expanded', 'false');
                }
            });

            if (btnMobileClearSearch) {
                btnMobileClearSearch.addEventListener('click', (e) => {
                    e.stopPropagation();
                    mobileSearchInput.value = '';
                    btnMobileClearSearch.style.display = 'none';
                    mobileLocationSuggestions.style.display = 'none';
                    mobileSearchInput.setAttribute('aria-expanded', 'false');
                    mobileSearchInput.focus();
                });
            }

            document.addEventListener('click', (e) => {
                if (!mobileSearchInput.contains(e.target) && !mobileLocationSuggestions.contains(e.target) && (!btnMobileClearSearch || !btnMobileClearSearch.contains(e.target))) {
                    mobileLocationSuggestions.style.display = 'none';
                    mobileSearchInput.setAttribute('aria-expanded', 'false');
                }
                const mobileListDropdown = document.getElementById('mobileSelectedLocationsList');
                if (mobileListDropdown && !mobileListDropdown.contains(e.target)) {
                    mobileListDropdown.style.display = 'none';
                }
            });
        }

        if (btnMobileSearchSubmit) {
            btnMobileSearchSubmit.addEventListener('click', (e) => {
                e.stopPropagation();
                const searchSubmitBtn = document.querySelector('.search-submit-btn-rect');
                if (searchSubmitBtn) {
                    searchSubmitBtn.click();
                }
            });
        }
        
        // --- Skeleton Loader Logic ---
        const skeletonGrid = document.getElementById('skeletonGrid');
        const mainPropertyGrid = document.getElementById('mainPropertyGrid');
        // Initialization handled at bottom of script to include sliders
        // -----------------------------
        
        // --- Clear Filters Logic ---
        const btnClearFilters = document.getElementById('btnClearFilters');
        if (btnClearFilters) {
            btnClearFilters.addEventListener('click', () => {
                window.location.href = 'search';
            });
        }
        
        // --- Enquiry Modal Logic ---
        const enquiryModal = document.getElementById('enquiryModal');
        const modalPropertyName = document.getElementById('modalPropertyName');
        const enquiryForm = document.getElementById('enquiryForm');
        
        const openEnquiryModal = (propName) => {
            if (modalPropertyName) modalPropertyName.textContent = propName;
            const propertyInput = document.getElementById('modalPropertyInput');
            if (propertyInput) propertyInput.value = propName;
            if (enquiryModal) {
                enquiryModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        };

        const closeEnquiryModal = () => {
            if (enquiryModal) {
                enquiryModal.classList.remove('active');
                document.body.style.overflow = '';
            }
        };

        // Delegate click for dynamic content
        document.addEventListener('click', (e) => {
            if (e.target.closest('.open-enquiry-btn')) {
                const btn = e.target.closest('.open-enquiry-btn');
                openEnquiryModal(btn.dataset.name);
            }
            if (e.target.closest('#closeEnquiryModal') || e.target.closest('#closeEnquiryModal2')) {
                closeEnquiryModal();
            }
            if (enquiryModal && e.target === enquiryModal) {
                closeEnquiryModal();
            }
        });

        if (enquiryForm) {
            enquiryForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const btn = enquiryForm.querySelector('.enquiry-btn-send');
                if (!btn) return;
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = '<svg class="icon-svg spin" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M12 4V2C6.48 2 2 6.48 2 12h2c0-4.41 3.59-8 8-8zm0 14v2c5.52 0 10-4.48 10-10h-2c0 4.41-3.59 8-8 8z"/></svg> SENDING...';
                
                const formData = new FormData(enquiryForm);
                
                fetch('admin-hbh/actions/submit-enquiry-ajax.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        btn.innerHTML = '<svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; fill: currentColor; margin-right: 5px; display: inline-block; vertical-align: middle;"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> ENQUIRY SENT!';
                        btn.style.background = '#2ecc71';
                        setTimeout(() => {
                            closeEnquiryModal();
                            enquiryForm.reset();
                            btn.disabled = false;
                            btn.innerHTML = originalText;
                            btn.style.background = '';
                        }, 1800);
                    } else {
                        alert(data.message || 'An error occurred. Please try again.');
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                })
                .catch(err => {
                    alert('Connection error. Please try again.');
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                });
            });
        }

        // Close on Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && enquiryModal && enquiryModal.classList.contains('active')) {
                closeEnquiryModal();
            }
        });

        // Helper function to update dynamic summary heading string
        const updateResultsSummaryText = () => {
            const summarySpan = document.getElementById('resultsSummaryText');
            if (!summarySpan) return;

            const activeCategoryBtn = document.querySelector('.buy-rent-toggle .toggle-btn.active');
            const modeText = (activeCategoryBtn && activeCategoryBtn.dataset.value === 'rent') ? 'for rent in Dubai' : 'for sale in Dubai';

            let bedsPrefix = '';
            const bedsWrapper = document.querySelector('.custom-select-wrapper[data-filter="beds"]');
            if (bedsWrapper) {
                const primaryGrid = bedsWrapper.querySelectorAll('.pill-grid')[0];
                if (primaryGrid) {
                    const activeBedBtn = primaryGrid.querySelector('.pill-btn.active');
                    if (activeBedBtn && activeBedBtn.dataset.value !== 'any') {
                        let text = activeBedBtn.textContent.trim();
                        text = text.replace(/Beds?/i, 'Bedroom').trim();
                        bedsPrefix = text + ' ';
                    }
                }
            }

            let typeText = 'Properties';
            const typeWrapper = document.querySelector('.custom-select-wrapper[data-filter="type"]');
            if (typeWrapper) {
                const activeTypeBtns = typeWrapper.querySelectorAll('.pill-btn.active');
                if (activeTypeBtns.length === 1 && activeTypeBtns[0].dataset.value !== 'any') {
                    typeText = activeTypeBtns[0].textContent.trim();
                } else if (activeTypeBtns.length > 1) {
                    typeText = 'Properties';
                }
            }

            summarySpan.textContent = `${bedsPrefix}${typeText} ${modeText}`;
        };
        
        // Buy / Rent Toggle
        const buyRentBtns = document.querySelectorAll('.buy-rent-toggle .toggle-btn');
        const statusFilterWrapper = document.getElementById('statusFilterWrapper');
        
        buyRentBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                buyRentBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                if (btn.dataset.value === 'rent') {
                    if (statusFilterWrapper) statusFilterWrapper.style.display = 'none';
                } else {
                    if (statusFilterWrapper) statusFilterWrapper.style.display = 'block';
                }
                updateResultsSummaryText();
            });
        });

        // Toggle Custom Selects
        selectWrappers.forEach(wrapper => {
            const trigger = wrapper.querySelector('.select-trigger');
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                // Close other selects
                selectWrappers.forEach(w => {
                    if (w !== wrapper) w.classList.remove('active');
                });
                wrapper.classList.toggle('active');
            });

            // Handle Pill Selection (Multi-select for Type, Single for others)
            const pillGrids = wrapper.querySelectorAll('.pill-grid');
            const filterType = wrapper.dataset.filter;
            const isMultiSelect = (filterType === 'type');

            pillGrids.forEach(grid => {
                const pillBtns = grid.querySelectorAll('.pill-btn');
                
                pillBtns.forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        e.stopPropagation(); // Keep dropdown open
                        
                        if (btn.dataset.value === 'any') {
                            // Select "Any", deselect others
                            pillBtns.forEach(b => b.classList.remove('active'));
                            btn.classList.add('active');
                        } else {
                            // Deselect "Any"
                            const anyBtn = grid.querySelector('.pill-btn[data-value="any"]');
                            if (anyBtn) anyBtn.classList.remove('active');
                            
                            if (isMultiSelect) {
                                btn.classList.toggle('active');
                                // If none selected, default back to Any
                                const anySelected = grid.querySelectorAll('.pill-btn.active').length > 0;
                                if (!anySelected && anyBtn) anyBtn.classList.add('active');
                            } else {
                                pillBtns.forEach(b => b.classList.remove('active'));
                                btn.classList.add('active');
                            }
                        }

                        // Update Trigger Text
                        let triggerText = filterType === 'beds' ? 'Beds & Baths' : filterType.charAt(0).toUpperCase() + filterType.slice(1);
                        
                        // For 'beds' wrapper, we only want the bedroom text, not the bathroom text, to show on the trigger.
                        // Assuming the first grid in 'beds' wrapper is the bedrooms grid.
                        const primaryGrid = pillGrids[0];
                        const activeBtns = primaryGrid.querySelectorAll('.pill-btn.active');
                        
                        if (activeBtns.length > 0 && activeBtns[0].dataset.value !== 'any') {
                            if (activeBtns.length === 1) {
                                triggerText = activeBtns[0].textContent;
                            } else {
                                triggerText = `${activeBtns.length} Selected`;
                            }
                        }
                        
                        // Don't change 'More' text
                        if (filterType !== 'more') {
                            trigger.querySelector('span').textContent = triggerText;
                        }
                        updateResultsSummaryText();
                    });
                });
            });
        });

        // Prevent dropdowns from closing when clicking inside them
        const allSelectOptions = document.querySelectorAll('.select-options');
        allSelectOptions.forEach(opts => {
            opts.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        });

        // Close dropdowns on outside click
        document.addEventListener('click', () => {
            selectWrappers.forEach(w => w.classList.remove('active'));
        });

        // Price Apply Logic
        const applyPriceBtn = document.querySelector('.btn-apply-price');
        if (applyPriceBtn) {
            applyPriceBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const min = document.getElementById('minPrice').value;
                const max = document.getElementById('maxPrice').value;
                const wrapper = document.querySelector('.custom-select-wrapper[data-filter="price"]');
                if (min || max) {
                    wrapper.querySelector('.select-trigger span').textContent = `${min || 0} - ${max || 'Any'}`;
                } else {
                    wrapper.querySelector('.select-trigger span').textContent = 'Price';
                }
                wrapper.classList.remove('active');
            });
        }

        // Main Search Button Logic (Connected to Backend)
        const searchSubmitBtn = document.querySelector('.search-submit-btn-rect');
        if (searchSubmitBtn) {
            searchSubmitBtn.addEventListener('click', () => {
                const params = new URLSearchParams();

                // 1. Category (Buy/Rent)
                const activeCategoryBtn = document.querySelector('.buy-rent-toggle .toggle-btn.active');
                if (activeCategoryBtn) params.set('category', activeCategoryBtn.dataset.value);

                // 2. Type (Multi-select)
                const activeTypes = Array.from(document.querySelectorAll('.custom-select-wrapper[data-filter="type"] .pill-btn.active'))
                    .map(btn => btn.dataset.value)
                    .filter(val => val !== 'any');
                if (activeTypes.length > 0) params.set('type', activeTypes[0]); // For now, single type in URL or join them

                // 3. Bedrooms
                const activeBed = document.querySelector('.custom-select-wrapper[data-filter="beds"] .pill-btn.active');
                if (activeBed && activeBed.dataset.value !== 'any') params.set('bedrooms', activeBed.dataset.value);

                // 4. Bathrooms
                const activeBath = document.querySelector('.custom-select-wrapper[data-filter="beds"] .pill-btn.bath-btn.active');
                if (activeBath && activeBath.dataset.value !== 'any') params.set('bathrooms', activeBath.dataset.value);

                // 5. Price
                const minP = document.getElementById('minPrice').value;
                const maxP = document.getElementById('maxPrice').value;
                if (minP) params.set('minPrice', minP);
                if (maxP) params.set('maxPrice', maxP);

                // 6. Size
                const minS = document.getElementById('minSize').value;
                const maxS = document.getElementById('maxSize').value;
                if (minS) params.set('minSize', minS);
                if (maxS) params.set('maxSize', maxS);

                // 7. Status
                const activeStatus = document.querySelector('.custom-select-wrapper[data-filter="status"] .pill-btn.active');
                if (activeStatus && activeStatus.dataset.value !== 'any') params.set('status', activeStatus.dataset.value);

                // 8. Keyword (q)
                let allQueries = [...selectedLocations];
                if (mainSearchInput && mainSearchInput.value.trim() !== '') {
                    allQueries.push(mainSearchInput.value.trim());
                }
                if (mobileSearchInput && mobileSearchInput.value.trim() !== '') {
                    allQueries.push(mobileSearchInput.value.trim());
                }
                if (allQueries.length > 0) {
                    params.set('q', allQueries.join(','));
                }

                // Redirect
                window.location.href = 'search?' + params.toString();
            });
        }

        // Handle Query Parameters from URL
        const urlParams = new URLSearchParams(window.location.search);
        const category = urlParams.get('category');
        const typeParam = urlParams.get('type');
        const qParam = urlParams.get('q');

        // Sync keyword input
        if (qParam && mainSearchInput) {
            selectedLocations = qParam.split(',').map(item => item.trim()).filter(item => item);
            if (typeof renderPills === 'function') {
                renderPills();
            } else {
                mainSearchInput.value = qParam;
            }
        }

        if (category) {
            const buyRentBtns = document.querySelectorAll('.buy-rent-toggle .toggle-btn');
            buyRentBtns.forEach(b => b.classList.remove('active'));
            
            let targetCategory = category.toLowerCase();
            if (targetCategory === 'off-plan') targetCategory = 'buy'; // Off-plan is a subset of Buy
            
            const matchingBtn = document.querySelector(`.buy-rent-toggle .toggle-btn[data-value="${targetCategory}"]`);
            if (matchingBtn) {
                matchingBtn.classList.add('active');
                if (targetCategory === 'rent') {
                    const statusWrapper = document.getElementById('statusFilterWrapper');
                    if (statusWrapper) statusWrapper.style.display = 'none';
                }
            }

            // If specifically 'off-plan', also select the Off-plan status pill
            if (category.toLowerCase() === 'off-plan') {
                const statusWrapper = document.getElementById('statusFilterWrapper');
                if (statusWrapper) {
                    const offPlanPill = statusWrapper.querySelector('.pill-btn[data-value="off-plan"]');
                    if (offPlanPill) {
                        statusWrapper.querySelectorAll('.pill-btn').forEach(p => p.classList.remove('active'));
                        offPlanPill.classList.add('active');
                        statusWrapper.querySelector('.select-trigger span').textContent = 'Off-plan';
                    }
                }
            }
        }

        if (typeParam && typeParam !== 'all') {
            const typeWrapper = document.querySelector('.custom-select-wrapper[data-filter="type"]');
            if (typeWrapper) {
                const typeText = typeParam.charAt(0).toUpperCase() + typeParam.slice(1);
                typeWrapper.querySelector('.select-trigger span').textContent = typeText;
                
                // Select the pill
                const pillBtns = typeWrapper.querySelectorAll('.pill-btn');
                pillBtns.forEach(b => b.classList.remove('active'));
                
                // Case insensitive matching for pills
                const targetPill = Array.from(pillBtns).find(btn => btn.dataset.value.toLowerCase() === typeParam.toLowerCase());
                if (targetPill) {
                    targetPill.classList.add('active');
                }
            }
        }

        // Sync numeric inputs
        const minP = urlParams.get('minPrice');
        const maxP = urlParams.get('maxPrice');
        if (minP) {
            const el = document.getElementById('minPrice');
            if (el) el.value = minP;
        }
        if (maxP) {
            const el = document.getElementById('maxPrice');
            if (el) el.value = maxP;
        }

        const minS = urlParams.get('minSize');
        const maxS = urlParams.get('maxSize');
        if (minS) {
            const el = document.getElementById('minSize');
            if (el) el.value = minS;
        }
        if (maxS) {
            const el = document.getElementById('maxSize');
            if (el) el.value = maxS;
        }

        // Sync Beds/Baths pills
        const bedsParam = urlParams.get('bedrooms');
        const bathsParam = urlParams.get('bathrooms');
        if (bedsParam) {
            const bedsWrapper = document.querySelector('.custom-select-wrapper[data-filter="beds"]');
            if (bedsWrapper) {
                const pillBtns = bedsWrapper.querySelectorAll('.pill-btn');
                const targetPill = Array.from(pillBtns).find(b => b.dataset.value === bedsParam);
                if (targetPill) {
                    pillBtns.forEach(p => p.classList.remove('active'));
                    targetPill.classList.add('active');
                    const triggerSpan = bedsWrapper.querySelector('.select-trigger span');
                    if (triggerSpan) triggerSpan.textContent = targetPill.textContent;
                }
            }
        }
        if (bathsParam) {
            const allPillGrids = document.querySelectorAll('.pill-grid');
            let bathsGrid = null;
            allPillGrids.forEach(grid => {
                if (grid.querySelector('.bath-btn')) bathsGrid = grid;
            });
            
            if (bathsGrid) {
                const bathBtns = bathsGrid.querySelectorAll('.bath-btn');
                bathBtns.forEach(p => p.classList.remove('active'));
                const targetPill = Array.from(bathBtns).find(b => b.dataset.value === bathsParam);
                if (targetPill) targetPill.classList.add('active');
            }
        }
        
        // Initialize dynamic heading string on load
        updateResultsSummaryText();

        // Image Slider Logic for Horizontal Cards
        const initSliders = () => {
            const propertyCards = document.querySelectorAll('.property-card');
            propertyCards.forEach(card => {
                const slider = card.querySelector('.image-slider');
                if (!slider) return;

                const nextBtn = card.querySelector('.nav-btn.next');
                const prevBtn = card.querySelector('.nav-btn.prev');
                const images = slider.querySelectorAll('.slider-item'); // Target the link wrappers
                let currentIndex = 0;

                if (images.length <= 1) {
                    if (nextBtn) nextBtn.style.display = 'none';
                    if (prevBtn) prevBtn.style.display = 'none';
                    return;
                }

                const updateSlider = () => {
                    slider.style.transform = `translateX(-${currentIndex * 100}%)`;
                };

                if (nextBtn) {
                    nextBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        currentIndex = (currentIndex + 1) % images.length;
                        updateSlider();
                    });
                }

                if (prevBtn) {
                    prevBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        currentIndex = (currentIndex - 1 + images.length) % images.length;
                        updateSlider();
                    });
                }
            });
        };

        // Initialize immediately if grid is already visible, or after timeout
        if (skeletonGrid && mainPropertyGrid) {
            setTimeout(() => {
                skeletonGrid.style.display = 'none';
                mainPropertyGrid.style.display = 'grid';
                initSliders(); // Initialize after grid is shown
            }, 1200);
        } else {
            initSliders();
        }
    }

    /**
     * Homepage Search Autocomplete Logic
     */
    const heroSearchInput = document.getElementById('heroSearchInput');
    const heroLocationSuggestions = document.getElementById('heroLocationSuggestions');

    if (heroSearchInput && heroLocationSuggestions && window.hbhLocations) {
        let highlightedIndex = -1;

        const renderSuggestions = (query) => {
            heroLocationSuggestions.innerHTML = '';
            highlightedIndex = -1;
            const q = query ? query.toLowerCase().trim() : '';

            // Filter matching locations
            const matches = window.hbhLocations.filter(loc => loc.toLowerCase().includes(q));

            if (matches.length > 0) {
                matches.forEach((match, index) => {
                    const div = document.createElement('div');
                    div.className = 'suggestion-item';
                    div.setAttribute('role', 'option');
                    div.dataset.index = index;
                    div.innerHTML = `<svg class="icon-svg suggestion-item-icon" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>${match}`;

                    div.addEventListener('click', (e) => {
                        e.stopPropagation();
                        selectSuggestion(match);
                    });
                    heroLocationSuggestions.appendChild(div);
                });
                heroLocationSuggestions.style.display = 'block';
                heroSearchInput.setAttribute('aria-expanded', 'true');
            } else {
                heroLocationSuggestions.style.display = 'none';
                heroSearchInput.setAttribute('aria-expanded', 'false');
            }
        };

        const selectSuggestion = (match) => {
            heroSearchInput.value = match;
            heroLocationSuggestions.style.display = 'none';
            heroSearchInput.setAttribute('aria-expanded', 'false');
            heroSearchInput.focus();
        };

        const updateHighlight = () => {
            const items = heroLocationSuggestions.querySelectorAll('.suggestion-item');
            items.forEach((item, index) => {
                if (index === highlightedIndex) {
                    item.classList.add('highlighted');
                    item.scrollIntoView({ block: 'nearest' });
                } else {
                    item.classList.remove('highlighted');
                }
            });
        };

        heroSearchInput.addEventListener('input', (e) => {
            renderSuggestions(e.target.value);
        });

        heroSearchInput.addEventListener('focus', (e) => {
            renderSuggestions(e.target.value);
        });

        heroSearchInput.addEventListener('keydown', (e) => {
            const items = heroLocationSuggestions.querySelectorAll('.suggestion-item');
            const isDropdownVisible = heroLocationSuggestions.style.display === 'block';

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (isDropdownVisible && items.length > 0) {
                    highlightedIndex = (highlightedIndex + 1) % items.length;
                    updateHighlight();
                } else {
                    renderSuggestions(heroSearchInput.value);
                }
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (isDropdownVisible && items.length > 0) {
                    highlightedIndex = (highlightedIndex - 1 + items.length) % items.length;
                    updateHighlight();
                }
            } else if (e.key === 'Enter') {
                if (isDropdownVisible && highlightedIndex >= 0 && items[highlightedIndex]) {
                    e.preventDefault();
                    selectSuggestion(items[highlightedIndex].textContent.trim());
                }
            } else if (e.key === 'Escape') {
                heroLocationSuggestions.style.display = 'none';
                heroSearchInput.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('click', (e) => {
            if (!heroSearchInput.contains(e.target) && !heroLocationSuggestions.contains(e.target)) {
                heroLocationSuggestions.style.display = 'none';
                heroSearchInput.setAttribute('aria-expanded', 'false');
            }
        });
    }
});


