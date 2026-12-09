import FormActions from "@/components/admin/form-actions";
import FormSection from "@/components/admin/form-section";
import ImageUploadField from "@/components/admin/image-upload-field";
import AdminPageHeader from "@/components/admin/page-header";
import { Checkbox } from "@/components/ui/checkbox";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import AppLayout from "@/layouts/app-layout";
import { MAX_IMAGE_UPLOAD_MB, MEDIA_RATIO, ratioHint } from "@/lib/media-ratio";
import { useForm, usePage } from "@inertiajs/react";
import { route } from "ziggy-js";

export default function DivisionFormPage() {
    const { division } = usePage().props;
    const isEdit = !!division;
    const { data, setData, post, processing, errors } = useForm({
        _method: isEdit ? "put" : "post",
        name: division?.name ?? "",
        slug: division?.slug ?? "",
        short_name: division?.short_name ?? "",
        description: division?.description ?? "",
        logo: null,
        cover_image: null,
        is_active: division?.is_active ?? true,
    });

    const submit = (event) => {
        event.preventDefault();
        post(isEdit ? route("admin.division.update", division.id) : route("admin.division.store"));
    };

    return (
        <AppLayout>
            <div className="space-y-6">
                <AdminPageHeader
                    title={isEdit ? "Ubah Divisi" : "Tambah Divisi"}
                    description="Lengkapi identitas divisi dan media pendukung untuk halaman publik."
                />

                <form onSubmit={submit} className="space-y-6">
                    <FormSection title="Informasi Divisi" description="Nama dan slug dipakai untuk identitas divisi serta URL halaman publik.">
                        <div className="grid gap-4 md:grid-cols-2">
                            {[
                                ["name", "Nama Divisi"],
                                ["slug", "Slug"],
                                ["short_name", "Singkatan / Nama Singkat"],
                            ].map(([key, label]) => (
                                <div key={key} className="grid gap-2">
                                    <Label htmlFor={key}>{label}</Label>
                                    <Input id={key} value={data[key]} onChange={(event) => setData(key, event.target.value)} />
                                    {errors[key] ? <p className="text-sm text-red-500">{errors[key]}</p> : null}
                                </div>
                            ))}
                        </div>
                        <div className="grid gap-2">
                            <Label htmlFor="description">Deskripsi Divisi</Label>
                            <Textarea id="description" rows={6} value={data.description} onChange={(event) => setData("description", event.target.value)} />
                            {errors.description ? <p className="text-sm text-red-500">{errors.description}</p> : null}
                        </div>
                    </FormSection>

                    <FormSection title="Media Divisi" description="Logo dan cover akan tetap dipertahankan bila Anda menyimpan tanpa memilih file baru.">
                        <div className="grid gap-6">
                            <ImageUploadField
                                id="logo"
                                label="Logo Divisi"
                                file={data.logo}
                                onChange={(file) => setData("logo", file)}
                                fallbackPath={division?.logo}
                                alt={division?.name ? `Logo ${division.name}` : "Logo divisi"}
                                emptyLabel="Belum ada logo divisi"
                                recommendedRatio={MEDIA_RATIO.divisionLogo.ratio}
                                ratioLabel={ratioHint(MEDIA_RATIO.divisionLogo)}
                                maxSizeMB={MAX_IMAGE_UPLOAD_MB}
                                previewClassName="object-contain p-4"
                                allowCrop={false}
                                error={errors.logo}
                            />
                            <ImageUploadField
                                id="cover_image"
                                label="Cover Divisi"
                                file={data.cover_image}
                                onChange={(file) => setData("cover_image", file)}
                                fallbackPath={division?.cover_image}
                                alt={division?.name ? `Cover ${division.name}` : "Cover divisi"}
                                emptyLabel="Belum ada cover divisi"
                                recommendedRatio={MEDIA_RATIO.divisionCover.ratio}
                                ratioLabel={ratioHint(MEDIA_RATIO.divisionCover)}
                                maxSizeMB={MAX_IMAGE_UPLOAD_MB}
                                error={errors.cover_image}
                            />
                        </div>
                    </FormSection>

                    <FormSection title="Pengaturan Tampilan" description="Status aktif menentukan apakah divisi bisa tampil pada halaman publik.">
                        <div className="grid gap-4 md:grid-cols-2">
                            <div className="rounded-lg border p-4">
                                <label className="flex items-center gap-3">
                                    <Checkbox checked={data.is_active} onCheckedChange={(value) => setData("is_active", !!value)} />
                                    <span>Aktifkan divisi untuk halaman publik</span>
                                </label>
                                {errors.is_active ? <p className="mt-2 text-sm text-red-500">{errors.is_active}</p> : null}
                            </div>
                        </div>
                    </FormSection>

                    <FormActions cancelHref={route("admin.division.index")} processing={processing} submitLabel="Simpan Divisi" processingLabel="Menyimpan Divisi..." />
                </form>
            </div>
        </AppLayout>
    );
}
