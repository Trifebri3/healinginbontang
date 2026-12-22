@extends('layouts.admin')

@section('admin_content')
<div class="container-fluid py-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-0 py-3">
            <h4 class="mb-0 fw-bold">Moderasi Testimoni</h4>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4">Nama</th>
                            <th>Pesan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(\App\Models\Testimonial::latest()->get() as $testi)
                        <tr>
                            <td class="px-4 fw-bold">{{ $testi->name }}</td>
                            <td style="max-width: 300px;">{{ Str::limit($testi->message, 50) }}</td>
                            <td>
                                @if($testi->is_active)
                                    <span class="badge rounded-pill bg-success px-3">Aktif</span>
                                @else
                                    <span class="badge rounded-pill bg-warning text-dark px-3">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    @if(!$testi->is_active)
                                        <form action="{{ route('admin.testimonials.approve', ['id' => $testi->id, 'status' => 1]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin mengaktifkan testimoni ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-primary">Approve</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.testimonials.approve', ['id' => $testi->id, 'status' => 0]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menonaktifkan testimoni ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Tolak</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection