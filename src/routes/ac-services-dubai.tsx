import { useEffect } from "react";
import { Link } from "react-router-dom";
import { CheckCircle2, Phone, Wind } from "lucide-react";
import { DUBAI_SOUTH_PATH } from "@/lib/seo";
import { cloudinarySrcSet } from "@/lib/images";
import acRepair from "@/assets/service-ac.jpg";
import acCleaning from "@/assets/product-3.webp";

const acHero = cloudinarySrcSet(
  "https://res.cloudinary.com/dg7r4k0up/image/upload/v1781679814/ac_dqt6h1.jpg",
  [640, 960, 1280],
);

const acServices = [
  "AC cleaning and servicing",
  "AC repair",
  "Gas top-up",
  "Duct cleaning",
  "AC installation and replacement",
  "Yearly AC maintenance",
];

const dubaiSouthPoints = [
  "Regular cleaning for better cooling and fresh air",
  "Quick checks of filters, coils and drainage",
  "Yearly care plans for villas in Dubai South",
];

const reasons = [
  "Qualified professional technicians",
  "Free inspection",
  "Clear quotation before any work starts",
  "One partner for AC, plumbing, electrical and handyman work",
];

const faqs = [
  {
    q: "How often should I service my AC in Dubai?",
    a: "Every 3 to 4 months is a good habit.",
    href: "/blog/how-often-service-ac-dubai",
    linkLabel: "How often should you service your AC in Dubai?",
  },
  {
    q: "Do you serve Dubai South?",
    a: "Yes, it is our main area. We also cover all of Dubai.",
  },
  {
    q: "Is the inspection free?",
    a: "Yes. Call or WhatsApp us to book.",
  },
  {
    q: "Can I get a yearly contract?",
    a: "Yes. We offer annual maintenance contracts for villas, apartments and offices.",
  },
];

function ContactButtons() {
  return (
    <div className="flex flex-wrap gap-3">
      <a href="tel:+971508001238" className="btn-primary">
        <Phone className="h-4 w-4" /> Call Now
      </a>
      <a
        href="https://wa.me/971508001238"
        target="_blank"
        rel="noreferrer noopener"
        className="btn-outline"
      >
        WhatsApp Us
      </a>
    </div>
  );
}

export default function AcServicesPage() {
  useEffect(() => {
    document.getElementById("fixoo-nova-home-schema")?.remove();
  }, []);

  return (
    <>
      <section className="px-6 lg:px-10 pt-24 pb-12 max-w-7xl mx-auto">
        <span className="eyebrow">AC SERVICE</span>
        <h1 className="font-display text-5xl sm:text-6xl mt-4 mb-6 max-w-4xl leading-tight">
          AC Service in Dubai, With Dedicated Support in{" "}
          <span className="text-gradient-gold">Dubai South</span>
        </h1>
        <p className="text-lg text-muted-foreground max-w-3xl leading-relaxed">
          A well-kept AC keeps your home or office cool and your electricity bill steady. Fixoo Nova
          looks after AC units across Dubai, and we are based close to Dubai South, so our team knows
          the area well. Qualified professional technicians. Free inspection.
        </p>
        <div className="mt-8">
          <ContactButtons />
        </div>
      </section>

      <section className="px-6 lg:px-10 pb-16 max-w-7xl mx-auto">
        <div className="overflow-hidden rounded-3xl border border-border shadow-elegant">
          <img
            src={acHero.src}
            srcSet={acHero.srcSet}
            sizes="100vw"
            alt="Fixoo Nova technician servicing a ceiling-mounted AC unit in Dubai"
            loading="eager"
            fetchPriority="high"
            width={1280}
            height={960}
            className="h-[320px] w-full object-cover sm:h-[440px]"
          />
        </div>
      </section>

      <section className="px-6 lg:px-10 pb-16 max-w-7xl mx-auto">
        <h2 className="font-display text-4xl sm:text-5xl mb-8">Our AC services</h2>
        <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
          {acServices.map((title) => (
            <div key={title} className="h-full p-6 premium-card premium-card-hover">
              <div className="icon-gold mb-4">
                <Wind className="h-5 w-5 text-primary-foreground" />
              </div>
              <h3 className="font-semibold text-base">{title}</h3>
            </div>
          ))}
        </div>
      </section>

      <section className="px-6 lg:px-10 pb-16 max-w-7xl mx-auto">
        <div className="grid items-center gap-10 lg:grid-cols-2">
          <div>
            <h2 className="font-display text-4xl sm:text-5xl mb-5">AC Service in Dubai South</h2>
            <p className="text-muted-foreground max-w-3xl leading-relaxed mb-6">
              <Link to={DUBAI_SOUTH_PATH} className="text-foreground underline-offset-4 hover:underline">
                Dubai South
              </Link>{" "}
              is our home ground. We look after AC units for villas, apartments and offices in Dubai
              South, Emaar South, Villanova and Expo City. Because we work in the area every day, we can
              plan visits easily and keep your AC running smoothly through the year.
            </p>
            <ul className="space-y-3">
              {dubaiSouthPoints.map((item) => (
                <li key={item} className="flex items-start gap-3 text-sm text-muted-foreground">
                  <CheckCircle2 className="h-5 w-5 text-primary mt-0.5 shrink-0" />
                  <span>{item}</span>
                </li>
              ))}
            </ul>
          </div>
          <div className="overflow-hidden rounded-3xl border border-border shadow-elegant">
            <img
              src={acCleaning}
              alt="Technician cleaning a wall-mounted AC unit during a Dubai service visit"
              loading="lazy"
              width={1280}
              height={960}
              sizes="(max-width: 1024px) 100vw, 50vw"
              className="aspect-[4/3] w-full object-cover"
            />
          </div>
        </div>
      </section>

      <section className="px-6 lg:px-10 pb-16 max-w-7xl mx-auto">
        <h2 className="font-display text-4xl sm:text-5xl mb-5">AC Service Across Dubai</h2>
        <p className="text-muted-foreground max-w-3xl leading-relaxed">
          We also serve JVC, JVT, Discovery Gardens, Damac Hills 2, Dubai Investments Park, Business
          Bay, Dubai Marina, Palm Jumeirah, Downtown Dubai and Al Barsha. The same team and the same
          care, wherever you are in Dubai.
        </p>
      </section>

      <section className="relative w-full overflow-hidden bg-[#0a1018] py-20 px-6 lg:px-10">
        <div className="mx-auto max-w-7xl">
          <h2 className="font-display text-4xl sm:text-5xl mb-8 text-white">Why Fixoo Nova?</h2>
          <ul className="grid sm:grid-cols-2 gap-4 max-w-4xl">
            {reasons.map((item) => (
              <li key={item} className="flex items-start gap-3 text-sm text-white/85">
                <CheckCircle2 className="h-5 w-5 text-primary mt-0.5 shrink-0" />
                <span>{item}</span>
              </li>
            ))}
          </ul>
        </div>
      </section>

      <section className="px-6 lg:px-10 py-16 max-w-7xl mx-auto">
        <div className="grid items-center gap-10 lg:grid-cols-2">
          <div className="overflow-hidden rounded-3xl border border-border shadow-elegant">
            <img
              src={acRepair}
              alt="AC technician inspecting an air conditioning unit for repair and yearly maintenance in Dubai"
              loading="lazy"
              width={1200}
              height={900}
              sizes="(max-width: 1024px) 100vw, 50vw"
              className="aspect-[4/3] w-full object-cover"
            />
          </div>
          <div>
            <h2 className="font-display text-4xl sm:text-5xl mb-5">Yearly AC care</h2>
            <p className="text-muted-foreground max-w-3xl leading-relaxed">
              Want your AC looked after all year? Our annual maintenance contract covers villas,
              apartments and offices. Ask us about it during your free inspection.{" "}
              <Link to="/maintenance-plan" className="text-foreground underline-offset-4 hover:underline">
                View the maintenance plan
              </Link>
              .
            </p>
          </div>
        </div>
      </section>

      <section className="relative w-full overflow-hidden bg-[#0a1018] py-20 px-6 lg:px-10" id="faq">
        <div className="relative mx-auto max-w-3xl">
          <div className="text-center mb-10">
            <span className="eyebrow text-white/65">FAQ</span>
            <h2 className="font-display text-4xl sm:text-5xl mt-3 text-white">Questions people ask</h2>
          </div>
          <div className="space-y-3">
            {faqs.map((faq) => (
              <details
                key={faq.q}
                className="group overflow-hidden rounded-2xl border border-white/10 bg-white/5 backdrop-blur-sm"
              >
                <summary className="cursor-pointer list-none p-5 text-left font-medium text-white marker:content-none [&::-webkit-details-marker]:hidden sm:p-6">
                  <span className="flex items-center justify-between gap-4">
                    {faq.q}
                    <span className="shrink-0 text-primary transition group-open:rotate-45">+</span>
                  </span>
                </summary>
                <p className="border-t border-white/10 px-5 pb-5 pt-0 text-sm leading-relaxed text-white/70 sm:px-6 sm:pb-6">
                  {faq.a}{" "}
                  {faq.href ? (
                    <Link to={faq.href} className="text-primary hover:underline">
                      {faq.linkLabel}
                    </Link>
                  ) : null}
                </p>
              </details>
            ))}
          </div>
        </div>
      </section>

      <section className="px-6 lg:px-10 py-16 max-w-7xl mx-auto">
        <div className="rounded-3xl border border-primary/20 bg-card p-10 lg:p-14 shadow-elegant">
          <h2 className="font-display text-4xl sm:text-5xl mb-4">
            Need AC service in Dubai or Dubai South?
          </h2>
          <p className="text-muted-foreground max-w-2xl leading-relaxed mb-8">
            Book your free inspection today.
          </p>
          <ContactButtons />
        </div>
      </section>
    </>
  );
}
