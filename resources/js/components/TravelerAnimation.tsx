export default function TravelerAnimation() {
    const cities = ['Mumbai', 'Delhi', 'Bangalore', 'Jaipur', 'Kolkata'];

    return (
        <div
            className="traveler-wrap hidden sm:block relative w-full h-20 mt-12 overflow-hidden"
            aria-hidden="true"
            style={{ pointerEvents: 'none' }}
        >
            {/* Dashed path */}
            <div className="absolute top-1/2 left-0 right-0 h-px border-t-2 border-dashed border-neutral-300" />

            {/* City marker dots */}
            <div className="absolute top-1/2 left-0 right-0 flex justify-between px-8 -translate-y-1/2">
                {cities.map((city) => (
                    <div key={city} className="flex flex-col items-center gap-1">
                        <span className="text-[10px] text-neutral-400 font-medium -translate-y-3">
                            {city}
                        </span>
                        <div className="w-2 h-2 rounded-full bg-neutral-300" />
                    </div>
                ))}
            </div>

            {/* Traveler character */}
            <div className="traveler absolute top-1/2 -translate-y-[70%]">
                {/* Head */}
                <div className="w-3.5 h-3.5 rounded-full bg-orange-400 mx-auto relative">
                    {/* Hair */}
                    <div className="absolute -top-0.5 left-0.5 w-2.5 h-1.5 rounded-t-full bg-neutral-700" />
                </div>
                {/* Body */}
                <div className="traveler-body w-3 h-5 bg-orange-500 rounded-sm mx-auto relative">
                    {/* Backpack */}
                    <div className="absolute -right-1.5 top-0.5 w-2 h-3.5 bg-emerald-500 rounded-sm" />
                    {/* Left arm */}
                    <div className="traveler-arm-left absolute -left-1 top-0.5 w-1 h-3 bg-orange-400 rounded-full origin-top" />
                    {/* Right arm */}
                    <div className="traveler-arm-right absolute -right-3 top-0.5 w-1 h-3 bg-orange-400 rounded-full origin-top" />
                </div>
                {/* Legs */}
                <div className="flex justify-center gap-px">
                    <div className="traveler-leg-left w-1 h-3.5 bg-neutral-600 rounded-b origin-top" />
                    <div className="traveler-leg-right w-1 h-3.5 bg-neutral-600 rounded-b origin-top" />
                </div>
            </div>
        </div>
    );
}
