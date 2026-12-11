// FAST WEBS client questionnaire: the single source for the /start form.
// Works for any business niche. Run `node resources/questionnaire/build.cjs`
// to regenerate the Blade partials in resources/views/partials/questionnaire/.
//
// Field types: text, email, tel, url, number, textarea, select, radio, cards, chips,
// styles (radio with color swatches). half: true pairs two short fields on one row.
// max: n limits how many chips can be picked.
// Never name a field after a form property (action, method, target, style, role,
// submit, reset, length, elements): it would hide that property from scripts.
// required: true makes the field (or one choice in a group) mandatory.
// show: 'name=value' shows the field only when that answer is picked.
// help: a hint under the field. placeholder: an example answer.

const yesNo = ['Yes', 'No', 'Not sure'];

module.exports = [
  {
    key: 'you', name: 'About you', short: 'You',
    intro: 'Who we’ll be working with. We only use these details to talk to you about your website.',
    fields: [
      { name: 'name', label: 'Your full name', type: 'text', required: true, autocomplete: 'name', half: true },
      { name: 'job_role', label: 'Your role in the business', type: 'text', placeholder: 'Owner, founder, marketing manager…', half: true },
      { name: 'email', label: 'Email address', type: 'email', required: true, autocomplete: 'email', half: true },
      { name: 'whatsapp', label: 'Phone or WhatsApp number', type: 'tel', required: true, autocomplete: 'tel', placeholder: '+1 555 123 4567', help: 'Include the country code, like +1 or +44.', half: true },
      { name: 'contact_pref', label: 'How should we contact you?', type: 'radio', options: ['Email', 'WhatsApp message', 'Either'] },
      { name: 'country', label: 'Country you’re based in', type: 'text', required: true, autocomplete: 'country-name' },
      { name: 'decision', label: 'Who approves the website?', type: 'radio', options: ['Me', 'Me and a partner', 'A team or board'] }
    ]
  },
  {
    key: 'business', name: 'Your business', short: 'Business',
    intro: 'The basics, so we understand what you do before we research your market.',
    fields: [
      { name: 'business', label: 'Business name', type: 'text', required: true, autocomplete: 'organization' },
      { name: 'industry', label: 'Industry', type: 'select', required: true, options: ['Restaurant, cafe or food', 'Beauty, salon or spa', 'Health, medical or dental', 'Fitness or wellness', 'Law or legal services', 'Accounting, finance or insurance', 'Real estate or property', 'Construction, trades or home services', 'Retail or online store', 'Fashion or jewelry', 'Hotel, travel or tourism', 'Education, training or coaching', 'Consulting or professional services', 'Technology, software or SaaS', 'Marketing, media or creative', 'Automotive', 'Events, weddings or photography', 'Manufacturing or wholesale', 'Logistics or transport', 'Nonprofit or community', 'Other'] },
      { name: 'industry_other', label: 'Tell us your industry', type: 'text', show: 'industry=Other' },
      { name: 'about', label: 'What does your business do? Describe it as you would to a new customer.', type: 'textarea', rows: 4, required: true },
      { name: 'model', label: 'Who do you sell to?', type: 'chips', options: ['Consumers (B2C)', 'Businesses (B2B)', 'Government or institutions'] },
      { name: 'operates', label: 'How do you operate?', type: 'chips', options: ['From a shop, office or clinic', 'At the customer’s location', 'Online only', 'Shipping products', 'Mixed'] },
      { name: 'areas', label: 'Where are your customers? Cities, regions or countries you serve', type: 'textarea', rows: 2, required: true },
      { name: 'founded', label: 'Year started', type: 'number', min: 1800, max: 2100, half: true },
      { name: 'size', label: 'Team size', type: 'radio', options: ['Just me', '2 to 10', '11 to 50', 'More than 50'] },
      { name: 'story', label: 'Your story: why did you start, and what do you care about?', type: 'textarea', rows: 3 },
      { name: 'usp', label: 'Why do customers choose you over others?', type: 'textarea', rows: 3, required: true, help: 'Your strengths: quality, speed, price, experience, guarantees, specialisms.' },
      { name: 'proof', label: 'Awards, certifications, memberships, press or notable clients', type: 'textarea', rows: 2, help: 'Only real ones. We never invent reviews, numbers or awards.' }
    ]
  },
  {
    key: 'offer', name: 'Products and services', short: 'Offer',
    intro: 'What you sell. The more detail here, the better your pages will be.',
    fields: [
      { name: 'services', label: 'List your main products or services, with a short description and price (or starting price) for each', type: 'textarea', rows: 6, required: true, placeholder: 'Teeth whitening: one-hour in-clinic treatment, from $299\nInvisalign: …' },
      { name: 'top', label: 'Which 3 bring in the most money or matter most?', type: 'textarea', rows: 2 },
      { name: 'show_prices', label: 'Should prices appear on the website?', type: 'radio', options: ['Yes, exact prices', 'Starting prices only', 'No, ask for a quote'] },
      { name: 'buy_process', label: 'How does a customer buy from you today, step by step?', type: 'textarea', rows: 3, placeholder: 'They message us, we send a quote, they book a date…' },
      { name: 'offers', label: 'Current offers, packages, guarantees or seasonal promotions', type: 'textarea', rows: 2 }
    ]
  },
  {
    key: 'customers', name: 'Your customers', short: 'Customers',
    intro: 'Who the website must win over. We write every page for these people.',
    fields: [
      { name: 'customers', label: 'Describe your ideal customer', type: 'textarea', rows: 3, required: true, placeholder: 'Age, job, income, location, situation…' },
      { name: 'problems', label: 'What problem or goal brings them to you?', type: 'textarea', rows: 3, required: true },
      { name: 'questions', label: 'What do they usually ask or worry about before buying?', type: 'textarea', rows: 3, help: 'These become your FAQs and the answers on your pages.' },
      { name: 'find_you', label: 'How do customers find you today?', type: 'chips', options: ['Google search', 'Google Maps', 'Instagram', 'Facebook', 'TikTok', 'LinkedIn', 'Word of mouth', 'Ads', 'Marketplaces', 'Walk-ins', 'Other'] },
      { name: 'languages', label: 'Languages your customers speak', type: 'text', placeholder: 'English, Spanish…' }
    ]
  },
  {
    key: 'market', name: 'Competitors and market', short: 'Market',
    intro: 'We research your competitors and the leading businesses in your niche before we design. Give us a head start.',
    fields: [
      { name: 'competitors', label: 'Your main competitors: names and website addresses', type: 'textarea', rows: 4, help: 'Up to 5. Local rivals and bigger brands are both useful.', placeholder: 'Bright Smile Dental: brightsmile.com\n…' },
      { name: 'leaders', label: 'The top companies in your niche you look up to (any country)', type: 'textarea', rows: 3 },
      { name: 'admire', label: 'Websites you love (any industry) and what you like about each', type: 'textarea', rows: 4, required: true, help: 'Paste the addresses. “I like the big photos” or “it feels premium” helps a lot.' },
      { name: 'dislike', label: 'Websites or styles you don’t want, and why', type: 'textarea', rows: 2 },
      { name: 'different', label: 'What do competitors do badly that you do well?', type: 'textarea', rows: 3 },
      { name: 'trends', label: 'Trends or changes you’re seeing in your market', type: 'textarea', rows: 2 }
    ]
  },
  {
    key: 'goals', name: 'Goals', short: 'Goals',
    intro: 'What the website has to achieve, so every page pushes in the same direction.',
    fields: [
      { name: 'goals', label: 'Main goals for the website', type: 'chips', required: true, options: ['More inquiries or leads', 'More bookings or appointments', 'More online sales', 'Look more credible and premium', 'Show our work or portfolio', 'Rank higher on Google', 'Explain our services clearly', 'Recruit staff', 'Save time answering questions'] },
      { name: 'main_action', label: 'The ONE action you most want visitors to take', type: 'radio', required: true, options: ['Fill in a form or request a quote', 'Book an appointment online', 'Buy online', 'Message us on WhatsApp', 'Call us', 'Visit our location', 'Sign up or subscribe'] },
      { name: 'success', label: 'What would success look like 6 months after launch?', type: 'textarea', rows: 2, placeholder: '20 new inquiries a month, fully booked weekends…' },
      { name: 'current', label: 'Do you have a website now?', type: 'radio', options: ['No, this is my first', 'Yes'] },
      { name: 'url', label: 'Your current website address', type: 'url', show: 'current=Yes', placeholder: 'https://yourbusiness.com' },
      { name: 'current_issues', label: 'What’s wrong with your current website?', type: 'textarea', rows: 3, show: 'current=Yes' },
      { name: 'keep', label: 'Anything on the current website you want to keep?', type: 'textarea', rows: 2, show: 'current=Yes' }
    ]
  },
  {
    key: 'site', name: 'Pages and features', short: 'Features',
    intro: 'Pages and revisions are unlimited. Tick everything you need now; we can add more later.',
    fields: [
      { name: 'type', label: 'What kind of website?', type: 'cards', required: true, options: [['Business website', 'Show your services and win inquiries', 'i-diamond'], ['Online store', 'Sell products online', 'i-store'], ['Landing page', 'One focused page for one offer', 'i-target'], ['Portfolio', 'Show off your work', 'i-layers']] },
      { name: 'products', label: 'Roughly how many products?', type: 'number', min: 1, show: 'type=Online store', help: 'Up to 20 products is included in the $50 plan. Larger stores are priced by units sold each month.' },
      { name: 'pages', label: 'Pages', type: 'chips', checked: ['Home', 'Contact'], options: ['Home', 'About', 'Services', 'A page for each service', 'Products or menu', 'Pricing', 'Portfolio or gallery', 'Case studies', 'Testimonials', 'Team', 'FAQ', 'Blog or news', 'Locations', 'Booking', 'Shop', 'Careers', 'Contact', 'Privacy and terms'] },
      { name: 'features', label: 'Features', type: 'chips', options: ['Contact or quote form', 'Online booking', 'Online payments', 'WhatsApp button', 'Live chat', 'Newsletter sign-up', 'Google Maps', 'Google reviews', 'Instagram feed', 'Price calculator', 'Members or client area', 'Multiple languages', 'Events calendar', 'Downloadable files', 'Video', 'Job applications'] },
      { name: 'integrations', label: 'Tools the website should connect to', type: 'textarea', rows: 2, placeholder: 'Calendly, Stripe, Mailchimp, a CRM, a booking system you already use…' }
    ]
  },
  {
    key: 'brand', name: 'Brand and design', short: 'Design',
    intro: 'How your business should look and feel. Skip anything you don’t know; we’ll propose it.',
    fields: [
      { name: 'logo', label: 'Do you have a logo?', type: 'radio', options: ['Yes, I’ll send it', 'Yes, but it needs refreshing', 'No, I need one'] },
      { name: 'colors', label: 'Brand colors (names or hex codes)', type: 'text', placeholder: 'Navy #0b1f3a and gold, or “no colors yet”', half: true },
      { name: 'fonts', label: 'Brand fonts or a brand guide, if you have one', type: 'text', half: true },
      { name: 'personality', label: 'Pick up to 3 words for your brand', type: 'chips', max: 3, options: ['Luxury', 'Premium', 'Friendly', 'Bold', 'Minimal', 'Playful', 'Corporate', 'Trustworthy', 'Warm', 'Modern', 'Classic', 'Techy', 'Natural', 'Energetic', 'Calm', 'Elegant'] },
      { name: 'look', label: 'Overall look', type: 'styles', options: ['Dark and luxurious', 'Light and minimal', 'Bold and colorful', 'Warm and friendly', 'Classic and elegant', 'Not sure, surprise me'] },
      { name: 'feel', label: 'How should a visitor feel in the first 5 seconds?', type: 'text', placeholder: 'Reassured, impressed, excited…' },
      { name: 'avoid', label: 'Anything to avoid (colors, images, words, styles)?', type: 'textarea', rows: 2 }
    ]
  },
  {
    key: 'content', name: 'Content', short: 'Content',
    intro: 'Words, photos and proof. Our team writes SEO-optimized text for every page if you need it.',
    fields: [
      { name: 'text', label: 'Website text', type: 'radio', options: ['Please write it for me', 'I’ll provide it', 'A mix of both'] },
      { name: 'photos', label: 'Photos and videos', type: 'radio', options: ['I have professional photos', 'I have phone photos', 'I have none yet'] },
      { name: 'files_link', label: 'Link to your files (Google Drive, Dropbox, WeTransfer)', type: 'url', help: 'Logo, photos, videos, menus, brochures. Make sure the link is shared with “anyone with the link”.' },
      { name: 'reviews', label: 'Where are your real customer reviews?', type: 'text', placeholder: 'Google, Trustpilot, Facebook, or paste a few with permission' },
      { name: 'contact_show', label: 'Contact details to show on the website', type: 'textarea', rows: 3, placeholder: 'Address, phone, email, opening hours, social media links' },
      { name: 'faq', label: 'Questions you want answered on the website', type: 'textarea', rows: 3 }
    ]
  },
  {
    key: 'domain', name: 'Domain and search', short: 'Domain',
    intro: 'Where your website will live and what people should find it for on Google.',
    fields: [
      { name: 'domain', label: 'Domain name', type: 'radio', options: ['I have one', 'Please buy one for me', 'Not sure yet'] },
      { name: 'domain_name', label: 'Your domain', type: 'text', show: 'domain=I have one', placeholder: 'yourbusiness.com' },
      { name: 'domain_ideas', label: 'Domain names you’d like us to check', type: 'text', show: 'domain=Please buy one for me' },
      { name: 'email_setup', label: 'Do you have business email addresses (like you@yourbusiness.com)?', type: 'radio', options: yesNo },
      { name: 'keywords', label: 'What should people be able to find you for on Google?', type: 'textarea', rows: 3, placeholder: 'emergency plumber Austin, luxury wedding photographer Dubai…' },
      { name: 'gbp', label: 'Do you have a Google Business Profile?', type: 'radio', options: yesNo }
    ]
  },
  {
    key: 'launch', name: 'Launch details', short: 'Launch',
    intro: 'Last step. Your 48-hour clock starts when this questionnaire reaches us.',
    fields: [
      { name: 'deadline', label: 'Any date the website must be live by?', type: 'text', placeholder: 'An opening, a launch, an event…' },
      { name: 'addons', label: 'Other services you’re interested in', type: 'chips', options: ['Social Media Management – SMM', 'Search Engine Optimization – SEO', 'Cybersecurity', 'Mobile Application Development'] },
      { name: 'source', label: 'How did you hear about FAST WEBS?', type: 'text' },
      { name: 'notes', label: 'Anything else we should know?', type: 'textarea', rows: 4 }
    ]
  }
];
